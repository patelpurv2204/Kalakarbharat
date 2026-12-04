<?php $__env->startSection('title', $user->name . ' — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'User Details'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap">
        <div style="width:72px;height:72px;border-radius:18px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,<?php echo e($user->avatar_color_1); ?>,<?php echo e($user->avatar_color_2); ?>);display:grid;place-items:center">
            <?php if($user->avatar): ?>
                <img src="<?php echo e(asset('storage/' . $user->avatar)); ?>" alt="<?php echo e($user->name); ?>" style="width:100%;height:100%;object-fit:cover">
            <?php else: ?>
                <span style="font-family:var(--font-display);font-weight:800;font-size:1.4rem;color:#fff"><?php echo e($user->getAvatarInitial()); ?></span>
            <?php endif; ?>
        </div>
        <div style="flex:1;min-width:220px">
            <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin:0 0 4px"><?php echo e($user->name); ?></h2>
            <p style="font-size:0.85rem;color:var(--ink-soft);margin:0"><?php echo e($user->email); ?> · <?php echo e($user->phone ?: 'No phone'); ?></p>
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px">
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
        <a href="<?php echo e(route('admin.users')); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">← All Users</a>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-top:22px;padding-top:18px;border-top:1px solid var(--line);font-size:0.82rem">
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Joined</p><p style="font-weight:600;margin:0"><?php echo e($user->created_at->format('M d, Y')); ?></p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Craft</p><p style="font-weight:600;margin:0"><?php echo e($user->craft ? ucfirst(str_replace('-', ' ', $user->craft)) : '—'); ?></p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Company</p><p style="font-weight:600;margin:0"><?php echo e($user->company_name ?: '—'); ?><?php echo e($user->company_stage ? ' · ' . ucfirst($user->company_stage) : ''); ?></p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Location</p><p style="font-weight:600;margin:0"><?php echo e($user->location ?: '—'); ?><?php echo e($user->pincode ? ' · ' . $user->pincode : ''); ?></p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Last Seen</p><p style="font-weight:600;margin:0"><?php echo e($user->last_seen_at?->diffForHumans() ?? 'Never'); ?></p></div>
        <div><p style="color:var(--ink-soft);margin:0 0 2px">Kaam Completed</p><p style="font-weight:600;margin:0"><?php echo e($user->kaam_count); ?></p></div>
    </div>

    <?php if($user->bio): ?>
        <p style="font-size:0.86rem;color:var(--ink-soft);line-height:1.6;margin:16px 0 0"><?php echo e($user->bio); ?></p>
    <?php endif; ?>

    <?php if($user->socialAccounts()): ?>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;padding-top:14px;border-top:1px solid var(--line)">
            <span style="font-size:0.76rem;color:var(--ink-soft);align-self:center">Social:</span>
            <?php $__currentLoopData = $user->socialAccounts(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($url); ?>" target="_blank" rel="noopener" class="tag tag-active" style="text-decoration:none"><?php echo e(ucfirst($platform)); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>

<div class="grid-4 stagger" style="margin-bottom:24px">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--success)">₹<?php echo e(inr_short($totals['released_to_creator'])); ?></div>
        <div class="stat-label">Released to Creator</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--violet)">₹<?php echo e(inr_short($totals['brand_funded_escrow'])); ?></div>
        <div class="stat-label">Brand-Funded Escrow</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--amber)">₹<?php echo e(inr_short($totals['awaiting_release'])); ?></div>
        <div class="stat-label">Awaiting Admin Release</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--warning)">₹<?php echo e(inr_short($totals['payout_pending'])); ?></div>
        <div class="stat-label">Payouts Pending</div>
    </div>
</div>

<div class="grid-4 stagger" style="margin-bottom:24px;border-top:1px solid var(--line)">
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--pink)">₹<?php echo e(inr_short($totals['spent'])); ?></div>
        <div class="stat-label">Total Funded (Brand Spend)</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--ink-soft)">₹<?php echo e(inr_short($totals['released_fee'])); ?></div>
        <div class="stat-label">Platform Fee (Released)</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--danger)">₹<?php echo e(inr_short($totals['refunded'])); ?></div>
        <div class="stat-label">Refunded</div>
    </div>
    <div class="card stat-card">
        <div class="stat-value" style="color:var(--lime)">₹<?php echo e(inr_short($user->isBrand() ? $totals['withdrawn'] : $totals['earned_released'])); ?></div>
        <div class="stat-label"><?php echo e($user->isBrand() ? 'Withdrawals Paid' : 'Earned Released'); ?></div>
    </div>

<?php if($user->isBrand()): ?>
<div class="card" style="margin-bottom:24px">
    <div class="card-header">
        <h3 class="card-title">Posted Kaam (<?php echo e($campaigns->count()); ?>)</h3>
        <span style="font-size:0.8rem;color:var(--ink-soft)">Total budget ₹<?php echo e(number_format($totals['posted_budget'])); ?></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Title</th><th>Craft</th><th>Budget</th><th>Deadline</th><th>Applicants</th><th>Status</th></tr></thead>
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
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No campaigns posted.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php if($user->isCreator()): ?>
<div class="grid-2" style="margin-bottom:24px">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Applications (<?php echo e($applications->where('status', '!=', 'accepted')->count()); ?>)</h3></div>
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
                    <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);padding:28px">No applications.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Secured Work (<?php echo e($applications->where('status', 'accepted')->count()); ?>)</h3></div>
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
                    <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:28px">No work secured yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Milestones (<?php echo e($milestones->count()); ?>)</h3></div>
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
                <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);padding:28px">No milestones.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($deliveries->count()): ?>
        <div style="padding:16px 0 0;border-top:1px solid var(--line);margin-top:8px">
            <p style="font-size:0.82rem;font-weight:600;margin:0 0 10px">Uploaded Work (<?php echo e($deliveries->count()); ?>)</p>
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

<div class="grid-2" style="margin-bottom:24px">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Creator Earnings (<?php echo e($payments->where('creator_id', $user->id)->count()); ?>)</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Brand</th><th>Amount</th><th>Fee</th><th>Net</th><th>Status</th><th>Released By</th><th>Date</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments->where('creator_id', $user->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($p->campaign->title ?? '—'); ?></td>
                        <td style="font-size:0.8rem"><?php echo e($p->brand?->name ?? '—'); ?></td>
                        <td>₹<?php echo e(number_format((float) $p->amount)); ?></td>
                        <td>₹<?php echo e(number_format((float) $p->fee)); ?></td>
                        <td style="font-weight:600">₹<?php echo e(number_format((float) $p->net)); ?></td>
                        <td><span class="badge badge-<?php echo e($p->status === 'released' ? 'success' : ($p->status === 'escrow' ? 'violet' : 'warning')); ?>"><?php echo e($p->status); ?></span></td>
                        <td style="font-size:0.8rem"><?php echo e($p->releasedBy?->name ?? ($p->status === 'released' ? '—' : '—')); ?></td>
                        <td style="font-size:0.8rem"><?php echo e($p->paid_at?->format('M d, Y') ?? $p->created_at->format('M d, Y')); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8" style="text-align:center;color:var(--ink-soft);padding:28px">No creator payments.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Brand Spend (<?php echo e($payments->where('brand_id', $user->id)->count()); ?>)</h3></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kaam</th><th>Creator</th><th>Amount</th><th>Fee</th><th>Net</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments->where('brand_id', $user->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                    <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);padding:28px">No brand spend.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if($user->isCreator()): ?>
<div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3 class="card-title">Payout Requests</h3></div>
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
                <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);padding:28px">No payout requests.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Reviews Received (<?php echo e($reviews->count()); ?>)</h3></div>
    <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="padding:12px 0;border-bottom:1px solid var(--line)">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div>
                    <p style="font-weight:600;font-size:0.88rem;margin:0"><?php echo e($review->brand->name ?? 'Brand'); ?> · <?php echo e($review->campaign->title ?? 'Kaam'); ?></p>
                    <p style="font-size:0.72rem;color:var(--ink-soft);margin:2px 0 0"><?php echo e($review->created_at->format('M d, Y')); ?></p>
                </div>
                <p style="margin:0;color:#f59e0b;letter-spacing:2px"><?php echo e(str_repeat('★', (int) $review->rating)); ?></p>
            </div>
            <?php if($review->comment): ?><p style="font-size:0.84rem;color:var(--ink-soft);margin:6px 0 0"><?php echo e($review->comment); ?></p><?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:14px 0 0">No reviews yet.</p>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if($user->isBrand() && $reviewsWritten->count()): ?>
<div class="card" style="margin-top:24px">
    <div class="card-header"><h3 class="card-title">Reviews Written (<?php echo e($reviewsWritten->count()); ?>)</h3></div>
    <?php $__currentLoopData = $reviewsWritten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="padding:12px 0;border-bottom:1px solid var(--line)">
            <p style="font-weight:600;font-size:0.88rem;margin:0"><?php echo e($review->creator->name ?? 'Creator'); ?> · <?php echo e(str_repeat('★', (int) $review->rating)); ?></p>
            <?php if($review->comment): ?><p style="font-size:0.84rem;color:var(--ink-soft);margin:6px 0 0"><?php echo e($review->comment); ?></p><?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views/pages/admin/user-detail.blade.php ENDPATH**/ ?>