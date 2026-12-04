<?php $__env->startSection('title', $user->name . ' — Individual Report'); ?>
<?php $__env->startSection('page-title', 'Individual Report'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .irp-hero { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; margin-bottom: 12px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
    .irp-avatar { width: 56px; height: 56px; border-radius: 16px; overflow: hidden; flex-shrink: 0; display: grid; place-items: center; }
    .irp-who { flex: 1; min-width: 220px; }
    .irp-name { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; margin: 0 0 2px; }
    .irp-meta { font-size: 0.8rem; color: var(--ink-soft); margin: 0 0 6px; }
    .irp-tags { display: flex; gap: 6px; flex-wrap: wrap; }
    .irp-actions { display: flex; gap: 8px; flex-wrap: wrap; }

    .irp-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 10px; }
    .irp-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 15px; }
    .irp-value { font-family: var(--font-display); font-size: 1.12rem; font-weight: 700; line-height: 1.1; }
    .irp-label { font-size: 0.7rem; color: var(--ink-soft); margin-top: 2px; }

    .irp-line { display: flex; flex-wrap: wrap; gap: 8px 18px; padding: 12px 16px; background: var(--paper); border: 1px solid var(--line); border-radius: 14px; font-size: 0.8rem; color: var(--ink-soft); margin-bottom: 18px; }
    .irp-line strong { color: var(--ink); font-family: var(--font-display); font-size: 0.9rem; }

    .irp-caption { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-soft); margin: 0 0 8px; }
    .irp-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px; }
    .irp-card { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; margin-bottom: 12px; }
    .irp-2 .irp-card { margin-bottom: 0; }
    .irp-card-head { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin-bottom: 10px; flex-wrap: wrap; }
    .irp-card-head h3 { font-family: var(--font-display); font-size: 0.95rem; font-weight: 700; margin: 0; }
    .irp-card-head span { font-size: 0.74rem; color: var(--ink-soft); }

    .irp-row { padding: 11px 0; border-bottom: 1px solid var(--line); }
    .irp-row:last-child { border-bottom: 0; }
    .irp-row-top { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .irp-row-title { font-weight: 600; font-size: 0.86rem; margin: 0; }
    .irp-row-sub { font-size: 0.73rem; color: var(--ink-soft); margin: 2px 0 0; }
    .irp-empty { color: var(--ink-soft); font-size: 0.83rem; padding: 18px 0; text-align: center; margin: 0; }

    @media (max-width: 900px) {
        .irp-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .irp-2 { grid-template-columns: minmax(0, 1fr); }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:16px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="irp-hero">
    <div class="irp-avatar" style="background:linear-gradient(135deg,<?php echo e($user->avatar_color_1); ?>,<?php echo e($user->avatar_color_2); ?>)">
        <?php if($user->avatar): ?>
            <img src="<?php echo e(asset('storage/' . $user->avatar)); ?>" alt="<?php echo e($user->name); ?>" style="width:100%;height:100%;object-fit:cover">
        <?php else: ?>
            <span style="font-family:var(--font-display);font-weight:800;font-size:1.25rem;color:#fff"><?php echo e($user->getAvatarInitial()); ?></span>
        <?php endif; ?>
    </div>
    <div class="irp-who">
        <h2 class="irp-name"><?php echo e($user->name); ?></h2>
        <p class="irp-meta"><?php echo e($user->email); ?> · <?php echo e($user->phone ?: 'No phone'); ?></p>
        <div class="irp-tags">
            <span class="badge badge-<?php echo e($user->role === 'admin' ? 'danger' : ($user->role === 'brand' ? 'pink' : 'violet')); ?>"><?php echo e(ucfirst($user->role)); ?></span>
            <?php if($user->isAdmin()): ?>
                <span class="badge badge-violet"><?php echo e($user->adminRoleLabel()); ?></span>
            <?php endif; ?>
            <span class="badge badge-<?php echo e($user->is_active ? 'success' : 'danger'); ?>"><?php echo e($user->is_active ? 'Active' : 'Suspended'); ?></span>
            <?php if($user->isCreator()): ?>
                <span class="badge badge-warning">LV <?php echo e($user->level); ?> · <?php echo e($user->rating); ?>★</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="irp-actions">
        <a href="<?php echo e(route('admin.reports.users')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">← All Reports</a>
        <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">User Details</a>
    </div>
</div>

<div class="irp-tiles">
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--success)">₹<?php echo e(inr_short($totals['released_to_creator'])); ?></div>
        <div class="irp-label">Released to creator</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--violet)">₹<?php echo e(inr_short($totals['brand_funded_escrow'])); ?></div>
        <div class="irp-label">Brand-funded escrow</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--amber)">₹<?php echo e(inr_short($totals['awaiting_release'])); ?></div>
        <div class="irp-label">Awaiting admin release</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--warning)">₹<?php echo e(inr_short($totals['payout_pending'])); ?></div>
        <div class="irp-label">Payouts pending</div>
    </div>
</div>

<div class="irp-tiles">
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--pink)">₹<?php echo e(inr_short($totals['spent'])); ?></div>
        <div class="irp-label">Total funded (brand spend)</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--ink-soft)">₹<?php echo e(inr_short($totals['released_fee'])); ?></div>
        <div class="irp-label">Platform fee (released)</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--danger)">₹<?php echo e(inr_short($totals['refunded'])); ?></div>
        <div class="irp-label">Refunded</div>
    </div>
    <div class="irp-tile">
        <div class="irp-value" style="color:var(--lime)">₹<?php echo e(inr_short($totals['withdrawn'])); ?></div>
        <div class="irp-label">Withdrawals paid</div>
    </div>
</div>

<div class="irp-line">
    <span><strong><?php echo e($totals['campaigns_count']); ?></strong> <?php echo e($user->isBrand() ? 'campaigns posted' : 'active users'); ?></span>
    <span><strong><?php echo e($totals['applications_count']); ?></strong> applications</span>
    <span><strong><?php echo e($totals['secured_count']); ?></strong> secured work</span>
    <span><strong><?php echo e($totals['milestones_count']); ?></strong> milestones</span>
    <span><strong><?php echo e($totals['deliveries_count']); ?></strong> deliveries</span>
    <span><strong><?php echo e($totals['reviews_received_count']); ?></strong> reviews received</span>
</div>

<?php if($user->isBrand()): ?>
<p class="irp-caption">Posted work</p>
<div class="irp-card">
    <div class="irp-card-head">
        <h3>Posted kaam (<?php echo e($campaigns->count()); ?>)</h3>
        <span>Total budget ₹<?php echo e(number_format($totals['posted_budget'])); ?></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Craft</th><th>Budget</th><th>Deadline</th><th>Applicants</th><th>Status</th><th>Funded</th><th>Escrowed</th><th>Released</th><th>Work Approved</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $campaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><a href="<?php echo e(route('campaigns.show', $c)); ?>" style="font-weight:600;color:var(--violet);text-decoration:none"><?php echo e($c->title); ?></a></td>
                    <td><?php echo e(ucfirst(str_replace('-', ' ', $c->craft))); ?></td>
                    <td>₹<?php echo e(number_format((float) $c->budget)); ?></td>
                    <td><?php if (isset($component)) { $__componentOriginaleb96935c58f9057bbf57d0243e98abbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.deadline-badge','data' => ['campaign' => $c]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('deadline-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['campaign' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($c)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $attributes = $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $component = $__componentOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?></td>
                    <td><?php echo e($c->applications_count); ?></td>
                    <td><span class="badge badge-<?php echo e($c->status === 'completed' ? 'success' : ($c->status === 'open' ? 'violet' : 'warning')); ?>"><?php echo e($c->status); ?></span></td>
                    <td><span class="badge badge-<?php echo e($c->isFunded() ? 'success' : 'danger'); ?>"><?php echo e($c->isFunded() ? 'Funded' : 'Unfunded'); ?></span></td>
                    <td style="font-weight:600;color:var(--violet)">₹<?php echo e(number_format((float) $c->escrowedAmount())); ?></td>
                    <td style="font-weight:600;color:var(--success)">₹<?php echo e(number_format((float) $c->payments()->where('status', 'released')->sum('amount'))); ?></td>
                    <td><span class="badge badge-<?php echo e($c->work_approved_at !== null ? 'success' : 'warning'); ?>"><?php echo e($c->work_approved_at !== null ? 'Approved' : 'Pending'); ?></span></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="10" style="text-align:center;color:var(--ink-soft);padding:24px">No campaigns posted.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php if($user->isCreator()): ?>
<p class="irp-caption">Work and milestones</p>
<div class="irp-2">
    <div class="irp-card">
        <div class="irp-card-head"><h3>Applications (<?php echo e($applications->where('status', '!=', 'accepted')->count()); ?>)</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Brand</th><th>Their Budget</th><th>Proposed</th><th>Deadline</th><th>Status</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $applications->where('status', '!=', 'accepted'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($app->campaign->title ?? '—'); ?></td>
                        <td style="font-size:0.8rem"><?php echo e($app->campaign->brand?->name ?? '—'); ?></td>
                        <td>₹<?php echo e(number_format((float) ($app->campaign?->budget ?? 0))); ?></td>
                        <td>₹<?php echo e($app->proposed_budget ? number_format((float) $app->proposed_budget) : '—'); ?></td>
                        <td><?php if($app->campaign): ?><?php if (isset($component)) { $__componentOriginaleb96935c58f9057bbf57d0243e98abbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.deadline-badge','data' => ['campaign' => $app->campaign]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('deadline-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['campaign' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($app->campaign)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $attributes = $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $component = $__componentOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?><?php else: ?> — <?php endif; ?></td>
                        <td><span class="badge badge-<?php echo e($app->status === 'rejected' ? 'danger' : ($app->status === 'pending' ? 'warning' : 'violet')); ?>"><?php echo e($app->statusLabel()); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:24px">No applications.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="irp-card">
        <div class="irp-card-head"><h3>Secured work (<?php echo e($applications->where('status', 'accepted')->count()); ?>)</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Brand</th><th>Agreed Rate</th><th>Deadline</th><th>Status</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $applications->where('status', 'accepted'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($app->campaign->title ?? '—'); ?></td>
                        <td style="font-size:0.8rem"><?php echo e($app->campaign->brand?->name ?? '—'); ?></td>
                        <td style="font-weight:600">₹<?php echo e(number_format((float) ($app->campaign?->agreedAmount() ?? $app->proposed_budget ?? 0))); ?></td>
                        <td><?php if($app->campaign): ?><?php if (isset($component)) { $__componentOriginaleb96935c58f9057bbf57d0243e98abbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.deadline-badge','data' => ['campaign' => $app->campaign]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('deadline-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['campaign' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($app->campaign)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $attributes = $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $component = $__componentOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?><?php else: ?> — <?php endif; ?></td>
                        <td><span class="badge badge-success">Accepted</span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:24px">No work secured yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="irp-card">
    <div class="irp-card-head"><h3>Milestones (<?php echo e($milestones->count()); ?>)</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Milestone</th><th>Kaam</th><th>Due</th><th>Status</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $milestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="font-weight:600"><?php echo e($ms->title); ?></td>
                    <td><?php echo e($ms->campaign->title ?? '—'); ?></td>
                    <td style="font-size:0.8rem"><?php echo e($ms->due_date?->format('M d, Y') ?? '—'); ?></td>
                    <td><span class="badge badge-<?php echo e($ms->status === 'approved' ? 'success' : ($ms->status === 'revision' ? 'danger' : 'warning')); ?>"><?php echo e(str_replace('-', ' ', $ms->status)); ?></span></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:24px">No milestones.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($deliveries->count()): ?>
        <div style="padding:14px 0 0;border-top:1px solid var(--line);margin-top:10px">
            <p style="font-size:0.82rem;font-weight:600;margin:0 0 10px">Uploaded work (<?php echo e($deliveries->count()); ?>)</p>
            <div style="display:flex;flex-direction:column;gap:8px">
                <?php $__currentLoopData = $deliveries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:10px 14px;background:var(--paper-2);border-radius:10px;font-size:0.82rem">
                        <a href="<?php echo e(asset('storage/' . $dl->file_path)); ?>" target="_blank" style="color:var(--violet);font-weight:600;word-break:break-all"><?php echo e($dl->file_name); ?></a>
                        <span style="color:var(--ink-soft)"><?php echo e($dl->campaign->title ?? '—'); ?> · <?php echo e($dl->created_at->format('M d, Y')); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<p class="irp-caption">Payments</p>
<div class="irp-2">
    <div class="irp-card">
        <div class="irp-card-head"><h3>Creator earnings (<?php echo e($creatorPayments->count()); ?>)</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Brand</th><th>Amount</th><th>Fee</th><th>Net</th><th>Status</th><th>Released By</th><th>Date</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $creatorPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($p->campaign->title ?? '—'); ?></td>
                        <td style="font-size:0.8rem"><?php echo e($p->brand?->name ?? '—'); ?></td>
                        <td>₹<?php echo e(number_format((float) $p->amount)); ?></td>
                        <td>₹<?php echo e(number_format((float) $p->fee)); ?></td>
                        <td style="font-weight:600">₹<?php echo e(number_format((float) $p->net)); ?></td>
                        <td><span class="badge badge-<?php echo e($p->status === 'released' ? 'success' : ($p->status === 'escrow' ? 'violet' : 'warning')); ?>"><?php echo e($p->status); ?></span></td>
                        <td style="font-size:0.8rem"><?php echo e($p->releasedBy?->name ?? '—'); ?></td>
                        <td style="font-size:0.8rem"><?php echo e($p->paid_at?->format('M d, Y') ?? $p->created_at->format('M d, Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" style="text-align:center;color:var(--ink-soft);padding:24px">No creator payments.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="irp-card">
        <div class="irp-card-head"><h3>Brand spend (<?php echo e($brandPayments->count()); ?>)</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Creator</th><th>Amount</th><th>Fee</th><th>Net</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $brandPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($p->campaign->title ?? '—'); ?></td>
                        <td style="font-size:0.8rem"><?php echo e($p->creator?->name ?? '—'); ?></td>
                        <td>₹<?php echo e(number_format((float) $p->amount)); ?></td>
                        <td>₹<?php echo e(number_format((float) $p->fee)); ?></td>
                        <td>₹<?php echo e(number_format((float) $p->net)); ?></td>
                        <td><span class="badge badge-<?php echo e($p->status === 'released' ? 'success' : ($p->status === 'escrow' ? 'violet' : 'warning')); ?>"><?php echo e($p->status); ?></span></td>
                        <td style="font-size:0.8rem"><?php echo e($p->paid_at?->format('M d, Y') ?? $p->created_at->format('M d, Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:24px">No brand spend.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if($user->isCreator()): ?>
<div class="irp-card">
    <div class="irp-card-head"><h3>Payout requests</h3></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Requested</th><th>Amount</th><th>Status</th><th>Platform Note</th><th>Processed</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $payoutRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payout): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="font-size:0.8rem"><?php echo e($payout->created_at->format('M d, Y')); ?></td>
                    <td style="font-weight:600">₹<?php echo e(number_format((float) $payout->amount)); ?></td>
                    <td><span class="badge badge-<?php echo e($payout->status === 'paid' ? 'success' : ($payout->status === 'rejected' ? 'danger' : 'warning')); ?>"><?php echo e($payout->statusLabel()); ?></span></td>
                    <td style="font-size:0.8rem;color:var(--ink-soft)"><?php echo e($payout->admin_note ?: '—'); ?></td>
                    <td style="font-size:0.8rem"><?php echo e($payout->processed_at?->format('M d, Y') ?? '—'); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:24px">No payout requests.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<p class="irp-caption">Reviews</p>
<div class="irp-card">
    <div class="irp-card-head"><h3>Reviews received (<?php echo e($reviews->count()); ?>)</h3></div>
    <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="irp-row">
            <div class="irp-row-top">
                <div>
                    <p class="irp-row-title"><?php echo e($review->brand?->name ?? 'Brand'); ?> · <?php echo e($review->campaign?->title ?? 'Kaam'); ?></p>
                    <p class="irp-row-sub"><?php echo e($review->created_at?->format('M d, Y')); ?></p>
                </div>
                <p style="margin:0;color:#f59e0b;letter-spacing:2px"><?php echo e(str_repeat('★', (int) ($review->rating ?? 0))); ?></p>
            </div>
            <?php if($review->comment): ?><p class="irp-row-sub" style="font-size:0.83rem"><?php echo e($review->comment); ?></p><?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="irp-empty">No reviews yet.</p>
    <?php endif; ?>
</div>

<?php if($user->isBrand() && $reviewsWritten->count()): ?>
<div class="irp-card">
    <div class="irp-card-head"><h3>Reviews written (<?php echo e($reviewsWritten->count()); ?>)</h3></div>
    <?php $__currentLoopData = $reviewsWritten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="irp-row">
            <p class="irp-row-title"><?php echo e($review->creator?->name ?? 'Creator'); ?> · <?php echo e(str_repeat('★', (int) ($review->rating ?? 0))); ?></p>
            <?php if($review->comment): ?><p class="irp-row-sub" style="font-size:0.83rem"><?php echo e($review->comment); ?></p><?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views/pages/admin/individual-report.blade.php ENDPATH**/ ?>