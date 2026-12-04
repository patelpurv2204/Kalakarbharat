<?php $__env->startSection('title', 'Reports — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Reports'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .rp-hero { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 20px 22px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .rp-hi { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; margin: 0 0 3px; }
    .rp-sub { font-size: 0.83rem; color: var(--ink-soft); margin: 0; max-width: 620px; }

    .rp-tiles { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 10px; }
    .rp-tile { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 15px; }
    .rp-value { font-family: var(--font-display); font-size: 1.12rem; font-weight: 700; line-height: 1.1; }
    .rp-label { font-size: 0.7rem; color: var(--ink-soft); margin-top: 2px; }

    .rp-line { display: flex; flex-wrap: wrap; gap: 8px 18px; padding: 12px 16px; background: var(--paper); border: 1px solid var(--line); border-radius: 14px; font-size: 0.8rem; color: var(--ink-soft); margin-bottom: 18px; }
    .rp-line strong { color: var(--ink); font-family: var(--font-display); font-size: 0.9rem; }

    .rp-caption { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: var(--ink-soft); margin: 0 0 8px; }
    .rp-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px; }
    .rp-card { background: var(--paper); border: 1px solid var(--line); border-radius: 18px; padding: 18px 20px; margin-bottom: 12px; }
    .rp-2 .rp-card { margin-bottom: 0; }
    .rp-card-head { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin-bottom: 10px; flex-wrap: wrap; }
    .rp-card-head h3 { font-family: var(--font-display); font-size: 0.95rem; font-weight: 700; margin: 0; }
    .rp-card-head span { font-size: 0.74rem; color: var(--ink-soft); }

    .rp-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--line); }
    .rp-row:last-child { border-bottom: 0; }
    .rp-avatar { width: 34px; height: 34px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .rp-rank { width: 22px; height: 22px; border-radius: 50%; color: #fff; display: grid; place-items: center; font-size: 0.7rem; font-weight: 700; flex-shrink: 0; }
    .rp-who { flex: 1; min-width: 0; }
    .rp-who-name { font-weight: 600; font-size: 0.87rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rp-who-sub { font-size: 0.73rem; color: var(--ink-soft); }
    .rp-amount { font-weight: 700; font-size: 0.87rem; }
    .rp-empty { color: var(--ink-soft); font-size: 0.83rem; padding: 18px 0; text-align: center; margin: 0; }

    .rp-bar-track { flex: 1; height: 8px; background: var(--line); border-radius: 4px; overflow: hidden; }
    .rp-bar { height: 100%; background: var(--violet); border-radius: 4px; }
    .rp-dot { width: 8px; height: 8px; border-radius: 50%; }

    @media (max-width: 900px) {
        .rp-tiles { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .rp-2 { grid-template-columns: minmax(0, 1fr); }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="rp-hero">
    <div>
        <h2 class="rp-hi">Platform reports</h2>
        <p class="rp-sub">Everything the platform has moved and made, in one place. Individual Reports shows the same numbers person by person.</p>
    </div>
    <a href="<?php echo e(route('admin.reports.users')); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Individual Reports →</a>
</div>

<div class="rp-tiles">
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--success)">₹<?php echo e(inr_short($releasedFee)); ?></div>
        <div class="rp-label">Revenue (fees, released)</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--warning)">₹<?php echo e(inr_short($stats['total_payouts'])); ?></div>
        <div class="rp-label">Payouts released</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--violet)">₹<?php echo e(inr_short($brandFundedEscrow)); ?></div>
        <div class="rp-label">Brand-funded escrow</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--amber)">₹<?php echo e(inr_short($awaitingRelease)); ?></div>
        <div class="rp-label">Awaiting admin release</div>
    </div>
</div>

<div class="rp-tiles">
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--ink-soft)">₹<?php echo e(inr_short($holdBeforeRelease)); ?></div>
        <div class="rp-label">Held before release request</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--success)">₹<?php echo e(inr_short($releasedToCreator)); ?></div>
        <div class="rp-label">Released to creators</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--danger)">₹<?php echo e(inr_short($refunded)); ?></div>
        <div class="rp-label">Refunded</div>
    </div>
    <div class="rp-tile">
        <div class="rp-value" style="color:var(--violet)"><?php echo e($stats['total_applications']); ?></div>
        <div class="rp-label">Applications received</div>
    </div>
</div>

<div class="rp-line">
    <span><strong><?php echo e($stats['total_users']); ?></strong> users</span>
    <span><?php echo e($stats['total_creators']); ?> creators · <?php echo e($stats['total_brands']); ?> brands</span>
    <span><strong><?php echo e($stats['total_campaigns']); ?></strong> kaam</span>
    <span><?php echo e($stats['open_campaigns']); ?> open</span>
    <span><strong><?php echo e($stats['total_milestones']); ?></strong> milestones tracked</span>
</div>

<p class="rp-caption">Money</p>
<div class="rp-2">
    <div class="rp-card">
        <div class="rp-card-head"><h3>Monthly revenue</h3><span>fees by month</span></div>
        <?php if($monthlyRevenue->count()): ?>
            <?php $__currentLoopData = $monthlyRevenue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rp-row">
                <span style="font-weight:600;min-width:72px;font-size:0.82rem"><?php echo e(date('M Y', mktime(0, 0, 0, (int) $m->month, 1, (int) $m->year))); ?></span>
                <div class="rp-bar-track">
                    <div class="rp-bar" style="width:<?php echo e(min($m->total / ($monthlyRevenue->max('total') ?: 1) * 100, 100)); ?>%"></div>
                </div>
                <span class="rp-amount" style="color:var(--violet)">₹<?php echo e(number_format($m->total)); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p class="rp-empty">No revenue data yet.</p>
        <?php endif; ?>
    </div>

    <div class="rp-card">
        <div class="rp-card-head"><h3>Payment status</h3><span>count and value</span></div>
        <?php if($paymentStatuses->count()): ?>
            <?php $__currentLoopData = $paymentStatuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ps): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $psColors = ['released' => 'var(--success)', 'pending' => 'var(--amber)', 'held' => 'var(--violet)', 'refunded' => 'var(--danger)'];
                $color = $psColors[$ps->status] ?? 'var(--ink-soft)';
            ?>
            <div class="rp-row" style="justify-content:space-between">
                <span style="display:inline-flex;align-items:center;gap:8px;font-weight:600;font-size:0.82rem;text-transform:capitalize">
                    <span class="rp-dot" style="background:<?php echo e($color); ?>"></span><?php echo e($ps->status); ?>

                </span>
                <span class="rp-amount" style="color:<?php echo e($color); ?>">₹<?php echo e(number_format($ps->total)); ?> <span style="opacity:.5;font-weight:500">(<?php echo e($ps->count); ?>)</span></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p class="rp-empty">No payments yet.</p>
        <?php endif; ?>
    </div>
</div>

<p class="rp-caption">Leaderboards</p>
<div class="rp-2">
    <div class="rp-card">
        <div class="rp-card-head"><h3>Top creators by released earnings</h3></div>
        <?php if($topCreators->count()): ?>
            <?php $__currentLoopData = $topCreators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rp-row">
                <span class="rp-rank" style="background:var(--violet)"><?php echo e($i + 1); ?></span>
                <div class="rp-avatar" style="background:linear-gradient(135deg,<?php echo e($c->avatar_color_1); ?>,<?php echo e($c->avatar_color_2); ?>)">
                    <?php if($c->avatar): ?><img src="<?php echo e(asset('storage/' . $c->avatar)); ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:10px"><?php endif; ?>
                </div>
                <div class="rp-who">
                    <div class="rp-who-name"><?php echo e($c->name); ?></div>
                    <div class="rp-who-sub"><?php echo e(ucfirst($c->craft ?? 'Multi-craft')); ?> · LV <?php echo e($c->level); ?></div>
                </div>
                <span class="rp-amount" style="color:var(--success)">₹<?php echo e(number_format($c->earned_payments_sum_net ?? 0)); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p class="rp-empty">No creator earnings yet.</p>
        <?php endif; ?>
    </div>

    <div class="rp-card">
        <div class="rp-card-head"><h3>Top brands by campaign spend</h3></div>
        <?php if($topBrands->count()): ?>
            <?php $__currentLoopData = $topBrands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rp-row">
                <span class="rp-rank" style="background:var(--pink)"><?php echo e($i + 1); ?></span>
                <div class="rp-avatar" style="background:linear-gradient(135deg,<?php echo e($b->avatar_color_1); ?>,<?php echo e($b->avatar_color_2); ?>)">
                    <?php if($b->avatar): ?><img src="<?php echo e(asset('storage/' . $b->avatar)); ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:10px"><?php endif; ?>
                </div>
                <div class="rp-who">
                    <div class="rp-who-name"><?php echo e($b->name); ?></div>
                    <div class="rp-who-sub"><?php echo e(ucfirst($b->company_stage ?? 'Startup')); ?> · <?php echo e($b->createdCampaigns->count()); ?> campaigns</div>
                </div>
                <span class="rp-amount" style="color:var(--pink)">₹<?php echo e(number_format($b->created_campaigns_sum_budget ?? 0)); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p class="rp-empty">No brand spend yet.</p>
        <?php endif; ?>
    </div>
</div>

<p class="rp-caption">Activity</p>
<div class="rp-card">
    <div class="rp-card-head"><h3>Creator activity</h3><span>top 10 by released earnings</span></div>
    <?php if($creatorActivity->count()): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Creator</th><th>Craft</th><th>Lv</th><th>Applications</th><th>Secured</th><th>Deliveries</th><th>Milestones</th><th>Released</th><th>In Escrow</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $creatorActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <?php if($c['avatar']): ?><img src="<?php echo e(asset('storage/' . $c['avatar'])); ?>" alt="" style="width:28px;height:28px;border-radius:50%;object-fit:cover"><?php endif; ?>
                                <span style="font-weight:600;color:var(--violet)"><?php echo e($c['name']); ?></span>
                            </div>
                        </td>
                        <td><?php echo e(ucfirst($c['craft'] ?? 'Multi-craft')); ?></td>
                        <td><?php echo e($c['level']); ?></td>
                        <td><?php echo e($c['applications']); ?></td>
                        <td><?php echo e($c['secured']); ?></td>
                        <td><?php echo e($c['deliveries']); ?></td>
                        <td><?php echo e($c['milestones']); ?></td>
                        <td style="font-weight:600;color:var(--success)">₹<?php echo e(number_format($c['released'])); ?></td>
                        <td style="color:var(--violet)">₹<?php echo e(number_format($c['escrow'])); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="rp-empty">No creator activity yet.</p>
    <?php endif; ?>
</div>

<div class="rp-card">
    <div class="rp-card-head"><h3>Campaign activity</h3><span><?php echo e($campaignActivity->count()); ?> kaam</span></div>
    <?php if($campaignActivity->count()): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Brand</th><th>Craft</th><th>Budget</th><th>Funded</th><th>Status</th><th>Claimed / Accepted</th><th>Applicants</th><th>Escrowed</th><th>Released</th><th>Work Approved</th><th>Deadline</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $campaignActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><a href="<?php echo e(route('campaigns.show', $c['brandId'] === null ? 0 : $c['brandId'])); ?>" style="font-weight:600;color:var(--violet);text-decoration:none;word-break:break-word"><?php echo e($c['title']); ?></a></td>
                        <td style="font-size:0.8rem"><?php echo e($c['brand']); ?></td>
                        <td><?php echo e(ucfirst(str_replace('-', ' ', $c['craft']))); ?></td>
                        <td>₹<?php echo e(number_format($c['budget'])); ?></td>
                        <td><span class="badge badge-<?php echo e($c['funded'] ? 'success' : 'danger'); ?>"><?php echo e($c['funded'] ? 'Funded' : 'Unfunded'); ?></span></td>
                        <td><span class="badge badge-<?php echo e($c['status'] === 'completed' ? 'success' : ($c['status'] === 'open' ? 'violet' : 'warning')); ?>"><?php echo e($c['status']); ?></span></td>
                        <td>
                            <?php if($c['acceptedCreator']): ?>
                                <span style="color:var(--success)"><?php echo e($c['acceptedCreator']); ?></span>
                                <?php if($c['acceptedProposed'] && (float) $c['acceptedProposed'] !== $c['budget']): ?>
                                    <span style="color:var(--warning);font-size:0.76rem">agreed ₹<?php echo e(number_format((float) $c['acceptedProposed'])); ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color:var(--ink-soft)"><?php echo e($c['claimState']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($c['applicants']); ?></td>
                        <td style="font-weight:600;color:var(--violet)">₹<?php echo e(number_format($c['escrowed'])); ?></td>
                        <td style="font-weight:600;color:var(--success)">₹<?php echo e(number_format($c['released'])); ?></td>
                        <td><span class="badge badge-<?php echo e($c['workApproved'] ? 'success' : 'warning'); ?>"><?php echo e($c['workApproved'] ? 'Approved' : 'Pending'); ?></span></td>
                        <td style="font-size:0.8rem"><?php echo e($c['deadline'] ?? '—'); ?><br><span style="color:var(--<?php echo e($c['deadlineState'] === 'overdue' ? 'danger' : ($c['deadlineState'] === 'due-soon' ? 'warning' : 'ink-soft')); ?>)"><?php echo e($c['deadlineLabel']); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="rp-empty">No campaign activity yet.</p>
    <?php endif; ?>
</div>

<p class="rp-caption">Latest</p>
<div class="rp-2">
    <div class="rp-card">
        <div class="rp-card-head"><h3>Recent applications</h3></div>
        <?php if($recentApplications->count()): ?>
            <?php $__currentLoopData = $recentApplications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rp-row">
                <div class="rp-avatar" style="background:linear-gradient(135deg,<?php echo e($app->creator->avatar_color_1); ?>,<?php echo e($app->creator->avatar_color_2); ?>)">
                    <?php if($app->creator->avatar): ?><img src="<?php echo e(asset('storage/' . $app->creator->avatar)); ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:10px"><?php endif; ?>
                </div>
                <div class="rp-who">
                    <div class="rp-who-name"><?php echo e($app->creator->name); ?> → <?php echo e($app->campaign->title); ?></div>
                    <div class="rp-who-sub"><?php echo e($app->created_at->diffForHumans()); ?></div>
                </div>
                <span class="status-badge status-<?php echo e($app->status); ?>" style="text-transform:capitalize"><?php echo e($app->status); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p class="rp-empty">No applications yet.</p>
        <?php endif; ?>
    </div>

    <div class="rp-card">
        <div class="rp-card-head"><h3>Recent payments</h3></div>
        <?php if($recentPayments->count()): ?>
            <?php $__currentLoopData = $recentPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rp-row">
                <div class="rp-avatar" style="background:linear-gradient(135deg,<?php echo e($p->creator->avatar_color_1 ?? '#6C3CE9'); ?>,<?php echo e($p->creator->avatar_color_2 ?? '#FF4D94'); ?>)">
                    <?php if($p->creator?->avatar): ?><img src="<?php echo e(asset('storage/' . $p->creator->avatar)); ?>" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:10px"><?php endif; ?>
                </div>
                <div class="rp-who">
                    <div class="rp-who-name"><?php echo e($p->creator->name ?? 'Not assigned'); ?> · <?php echo e($p->campaign->title ?? 'Campaign'); ?></div>
                    <div class="rp-who-sub"><?php echo e($p->created_at->diffForHumans()); ?></div>
                </div>
                <span class="rp-amount" style="color:var(--success)">+₹<?php echo e(number_format($p->net)); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <p class="rp-empty">No payments yet.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\admin\reports.blade.php ENDPATH**/ ?>