<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Campaign extends Model
{
    use HasFactory;

    /**
     * How long a creator's proposal holds a kaam before the brand must answer.
     * After this the kaam reopens to every other creator.
     */
    public const CLAIM_WINDOW_MINUTES = 60;

    protected $fillable = [
        'brand_id', 'title', 'description', 'craft', 'budget',
        'deadline', 'status', 'applicants_count', 'tags', 'deliverables',
        'claimed_by', 'claimed_at', 'funded_at', 'work_approved_at',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'deadline' => 'date',
        'tags' => 'array',
        'deliverables' => 'array',
        'claimed_at' => 'datetime',
        'funded_at' => 'datetime',
        'work_approved_at' => 'datetime',
    ];

    /**
     * True once the brand has paid the full budget to the platform.
     * Unfunded kaam is never shown to creators.
     */
    public function isFunded(): bool
    {
        return $this->funded_at !== null;
    }

    /**
     * True once the brand has approved the finished work.
     */
    public function isWorkApproved(): bool
    {
        return $this->work_approved_at !== null;
    }

    /**
     * Whole days from today until the project deadline. Negative when the
     * deadline has already passed.
     */
    public function daysUntilDeadline(): ?int
    {
        if (! $this->deadline) {
            return null;
        }

        return (int) now()->startOfDay()->diffInDays($this->deadline->copy()->startOfDay(), false);
    }

    /**
     * The deadline has passed while the kaam is still active.
     */
    public function isOverdue(): bool
    {
        $days = $this->daysUntilDeadline();

        return $days !== null && $days < 0
            && ! in_array($this->status, ['completed', 'cancelled'], true);
    }

    /**
     * due-soon | on-track | overdue | closed | none — used for deadline badges.
     */
    public function deadlineState(): string
    {
        $days = $this->daysUntilDeadline();

        if ($days === null) {
            return 'none';
        }

        if (in_array($this->status, ['completed', 'cancelled'], true)) {
            return 'closed';
        }

        if ($days < 0) {
            return 'overdue';
        }

        return $days <= 3 ? 'due-soon' : 'on-track';
    }

    /**
     * Human label for the deadline badge, e.g. "5 days left" / "2 days overdue".
     */
    public function deadlineLabel(): string
    {
        $days = $this->daysUntilDeadline();

        if ($days === null) {
            return 'No deadline';
        }

        if (in_array($this->status, ['completed', 'cancelled'], true)) {
            return 'Closed ' . $this->deadline->format('M d, Y');
        }

        return match (true) {
            $days < -1 => abs($days) . ' days overdue',
            $days === -1 => '1 day overdue',
            $days === 0 => 'Due today',
            $days === 1 => '1 day left',
            default => $days . ' days left',
        };
    }

    /**
     * The money the platform is holding for this kaam.
     */
    public function escrowPayment(): ?Payment
    {
        return $this->payments()->where('status', 'escrow')->latest()->first();
    }

    /**
     * The proposal the brand hired, if a creator has been accepted.
     */
    public function acceptedApplication(): ?Application
    {
        return $this->applications()
            ->where('status', 'accepted')
            ->latest()
            ->first();
    }

    /**
     * The rate the brand and creator actually agreed on. Falls back to the
     * posted budget when the creator did not propose a different rate.
     */
    public function agreedAmount(): float
    {
        $proposed = $this->acceptedApplication()?->proposed_budget;

        return round((float) ($proposed ?? $this->budget), 2);
    }

    /**
     * Money already collected for this kaam — held in escrow or already paid
     * out to the creator. Both count as funded.
     */
    public function escrowedAmount(): float
    {
        return round((float) $this->payments()
            ->whereIn('status', ['escrow', 'released'])
            ->sum('amount'), 2);
    }

    /**
     * The remainder the brand still owes after accepting a proposal whose
     * rate is above the budget that was already funded.
     */
    public function topUpDue(): float
    {
        if (! $this->isFunded()) {
            return 0.0;
        }

        $collected = $this->escrowedAmount();

        // No escrow row means no money has actually been collected yet.
        if ($collected <= 0) {
            return 0.0;
        }

        return max(0.0, round($this->agreedAmount() - $collected, 2));
    }

    public function claimer()
    {
        return $this->belongsTo(User::class, 'claimed_by');
    }

    /**
     * True once any creator has applied — the kaam is locked to them.
     */
    public function isClaimed(): bool
    {
        return $this->claimed_by !== null;
    }

    /**
     * When the current proposal's one hour window closes.
     */
    public function claimExpiresAt(): ?Carbon
    {
        return $this->claimed_at?->copy()->addMinutes(self::CLAIM_WINDOW_MINUTES);
    }

    /**
     * Release a claim the brand never answered and expire its proposal, so
     * other creators can apply again.
     */
    public function releaseExpiredClaim(): bool
    {
        if ($this->status !== 'open' || $this->claimed_by === null || $this->claimed_at === null) {
            return false;
        }

        if ($this->claimExpiresAt()->isFuture()) {
            return false;
        }

        if ($this->applications()->where('status', 'accepted')->exists()) {
            return false;
        }

        DB::transaction(function () {
            $pending = $this->applications()
                ->where('status', 'pending')
                ->whereNull('expired_at')
                ->get();

            foreach ($pending as $application) {
                $application->update(['expired_at' => now()]);

                Notification::createFor(
                    userId: $application->creator_id,
                    type: 'application',
                    title: 'Proposal expired for ' . $this->title,
                    body: 'The brand did not respond within an hour, so the kaam is open again. You can apply once more.',
                    icon: '⌛',
                    link: '/campaigns/' . $this->id,
                );
            }

            $this->forceFill(['claimed_by' => null, 'claimed_at' => null])->save();
        });

        return true;
    }

    /**
     * Housekeeping: reopen every kaam whose proposal window has lapsed.
     */
    public static function releaseExpiredClaims(): int
    {
        $released = 0;

        static::where('status', 'open')
            ->whereNotNull('claimed_by')
            ->whereNotNull('claimed_at')
            ->where('claimed_at', '<=', now()->subMinutes(self::CLAIM_WINDOW_MINUTES))
            ->whereDoesntHave('applications', fn ($query) => $query->where('status', 'accepted'))
            ->get()
            ->each(function (Campaign $campaign) use (&$released) {
                if ($campaign->releaseExpiredClaim()) {
                    $released++;
                }
            });

        return $released;
    }

    /**
     * Only funded kaam can be browsed, opened or applied to by creators.
     */
    public function scopeFunded($query)
    {
        return $query->whereNotNull('funded_at');
    }

    public function brand()
    {
        return $this->belongsTo(User::class, 'brand_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function topUps()
    {
        return $this->hasMany(PaymentTopup::class);
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }
}
