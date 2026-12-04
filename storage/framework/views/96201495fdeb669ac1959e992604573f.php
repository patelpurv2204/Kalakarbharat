<?php $__env->startSection('title', 'Milestones — ' . $campaign->title); ?>
<?php $__env->startSection('page-title', 'Milestones'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .ms-header { display: flex; align-items: center; gap: 16px; margin-bottom: 24px; flex-wrap: wrap; }
    .ms-header-info { flex: 1; }
    .ms-header-info h2 { font-family: var(--font-display); font-weight: 700; font-size: 1.1rem; margin: 0 0 4px; }
    .ms-header-info p { font-size: 0.78rem; color: var(--ink-soft); margin: 0; }

    .ms-progress { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; }
    .ms-progress-bar { flex: 1; height: 8px; border-radius: 4px; background: var(--line); overflow: hidden; }
    .ms-progress-fill { height: 100%; border-radius: 4px; transition: width 0.4s; }
    .ms-progress-text { font-size: 0.78rem; font-weight: 600; color: var(--ink-soft); white-space: nowrap; }

    .ms-list { display: flex; flex-direction: column; gap: 12px; }
    .ms-item { border: 1px solid var(--line); border-radius: 14px; padding: 18px 20px; transition: all 0.15s; background: var(--paper); }
    .ms-item:hover { border-color: var(--violet); }
    .ms-top { display: flex; align-items: center; gap: 12px; }
    .ms-order { width: 32px; height: 32px; border-radius: 10px; display: grid; place-items: center; font-weight: 700; font-size: 0.8rem; color: #fff; flex-shrink: 0; }
    .ms-order.pending { background: #6b7280; }
    .ms-order.in-progress { background: var(--violet); }
    .ms-order.submitted { background: #f59e0b; }
    .ms-order.approved { background: #22c55e; }
    .ms-order.revision { background: #ef4444; }
    .ms-title { flex: 1; font-weight: 600; font-size: 0.95rem; }
    .ms-due { font-size: 0.72rem; color: var(--ink-soft); white-space: nowrap; }

    .ms-badge { padding: 4px 10px; border-radius: 8px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; }
    .ms-badge.pending { background: rgba(107,114,128,0.1); color: #6b7280; }
    .ms-badge.in-progress { background: rgba(108,60,233,0.1); color: var(--violet); }
    .ms-badge.submitted { background: rgba(245,158,11,0.1); color: #d97706; }
    .ms-badge.approved { background: rgba(34,197,94,0.1); color: #16a34a; }
    .ms-badge.revision { background: rgba(239,68,68,0.1); color: #dc2626; }

    .ms-desc { font-size: 0.82rem; color: var(--ink-soft); margin: 8px 0 0 44px; line-height: 1.5; }
    .ms-creator { display: flex; align-items: center; gap: 8px; margin: 10px 0 0 44px; }
    .ms-creator-av { width: 24px; height: 24px; border-radius: 6px; display: grid; place-items: center; font-size: 0.6rem; font-weight: 700; color: #fff; }
    .ms-creator-name { font-size: 0.78rem; font-weight: 500; color: var(--ink-soft); }

    .ms-delivery { margin: 10px 0 0 44px; padding: 12px 16px; background: var(--paper-2); border-radius: 10px; border-left: 3px solid #f59e0b; }
    .ms-delivery p { margin: 0; font-size: 0.82rem; }
    .ms-delivery a { color: var(--violet); font-weight: 600; word-break: break-all; }

    .ms-revision-note { margin: 8px 0 0 44px; padding: 10px 14px; background: rgba(239,68,68,0.06); border-left: 3px solid #ef4444; border-radius: 0 10px 10px 0; }
    .ms-revision-note p { margin: 0; font-size: 0.8rem; color: #dc2626; }

    .ms-actions { display: flex; gap: 8px; margin-top: 12px; margin-left: 44px; flex-wrap: wrap; }
    .ms-btn { padding: 8px 16px; border-radius: 8px; font-size: 0.78rem; font-weight: 600; border: none; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: all 0.12s; }
    .ms-btn:hover { transform: translateY(-1px); }
    .ms-btn-approve { background: #22c55e; color: #fff; }
    .ms-btn-revision { background: #ef4444; color: #fff; }
    .ms-btn-delete { background: none; color: var(--ink-soft); border: 1px solid var(--line); }
    .ms-btn-delete:hover { color: #ef4444; border-color: #ef4444; }

    .ms-add-form { border: 2px dashed var(--violet); border-radius: 14px; padding: 20px; margin-top: 16px; }
    .ms-add-form h4 { font-family: var(--font-display); font-weight: 700; font-size: 0.95rem; margin: 0 0 14px; }
    .ms-add-form input, .ms-add-form textarea { width: 100%; padding: 10px 14px; border-radius: 10px; border: 1.5px solid var(--line); background: var(--paper); color: var(--ink); font-size: 0.88rem; outline: none; margin-bottom: 10px; font-family: inherit; }
    .ms-add-form input:focus, .ms-add-form textarea:focus { border-color: var(--violet); }
    .ms-add-form textarea { min-height: 60px; resize: vertical; }
    .ms-add-form label { font-size: 0.78rem; font-weight: 600; color: var(--ink-soft); display: block; margin-bottom: 4px; }

    /* Modal */
    .ms-modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; display: none; align-items: center; justify-content: center; }
    .ms-modal-overlay.open { display: flex; }
    .ms-modal-box { background: var(--paper); border-radius: 16px; padding: 28px; width: 90%; max-width: 440px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); animation: msModalIn 0.2s ease-out; }
    @keyframes msModalIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .ms-modal-box h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.05rem; margin: 0 0 14px; }
    .ms-modal-box textarea { width: 100%; padding: 10px 14px; border-radius: 10px; border: 1.5px solid var(--line); background: var(--paper-2); color: var(--ink); font-size: 0.88rem; outline: none; margin-bottom: 12px; font-family: inherit; min-height: 80px; resize: vertical; }
    .ms-modal-box textarea:focus { border-color: var(--violet); }
    .ms-modal-actions { display: flex; gap: 8px; justify-content: flex-end; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="ms-header">
    <a href="<?php echo e(route('brand.dashboard')); ?>" style="font-size:0.82rem;color:var(--violet);font-weight:600;text-decoration:none">← Back to Dashboard</a>
    <div class="ms-header-info">
        <h2><?php echo e($campaign->title); ?></h2>
        <p style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">₹<?php echo e(number_format($campaign->budget)); ?> · Due <?php echo e($campaign->deadline ? $campaign->deadline->format('M d, Y') : 'TBD'); ?> <?php if (isset($component)) { $__componentOriginaleb96935c58f9057bbf57d0243e98abbd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.deadline-badge','data' => ['campaign' => $campaign]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('deadline-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['campaign' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($campaign)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $attributes = $__attributesOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__attributesOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd)): ?>
<?php $component = $__componentOriginaleb96935c58f9057bbf57d0243e98abbd; ?>
<?php unset($__componentOriginaleb96935c58f9057bbf57d0243e98abbd); ?>
<?php endif; ?></p>
        <form method="POST" action="<?php echo e(route('brand.campaigns.deadline', $campaign)); ?>" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:8px">
            <?php echo csrf_field(); ?>
            <input type="date" name="deadline" required min="<?php echo e(now()->addDay()->format('Y-m-d')); ?>"
                value="<?php echo e($campaign->deadline?->format('Y-m-d')); ?>"
                style="padding:6px 10px;border-radius:8px;border:1px solid var(--line);background:var(--paper);color:var(--ink);font-size:0.78rem">
            <button type="submit" class="btn btn-ghost btn-sm">Update deadline</button>
        </form>
    </div>
    <div class="ms-badge <?php echo e($campaign->status); ?>"><?php echo e($campaign->status); ?></div>
</div>

<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:#22c55e;font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php $topUpDue = $campaign->topUpDue(); ?>
<?php if($topUpDue > 0): ?>
<div class="card" style="margin-bottom:20px;border:1.5px solid rgba(245,158,11,0.35);display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
    <div>
        <p style="font-weight:700;margin:0 0 4px">₹<?php echo e(number_format($topUpDue)); ?> of the agreed rate is still unpaid</p>
        <p style="font-size:0.82rem;color:var(--ink-soft);margin:0">
            The creator's accepted rate is ₹<?php echo e(number_format($campaign->agreedAmount())); ?> and ₹<?php echo e(number_format($campaign->escrowedAmount())); ?> is in escrow.
            Pay the difference before approving the finished work.
        </p>
    </div>
    <a href="<?php echo e(route('payments.topup', $campaign)); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Pay remaining ₹<?php echo e(number_format($topUpDue)); ?></a>
</div>
<?php endif; ?>


<?php
    $approved = $milestones->where('status', 'approved')->count();
    $total = $milestones->count();
    $progress = $total > 0 ? round(($approved / $total) * 100) : 0;
    $progressColor = $progress >= 100 ? '#22c55e' : ($progress >= 50 ? '#f59e0b' : 'var(--violet)');
?>
<div class="ms-progress">
    <div class="ms-progress-bar">
        <div class="ms-progress-fill" style="width:<?php echo e($progress); ?>%;background:<?php echo e($progressColor); ?>"></div>
    </div>
    <span class="ms-progress-text"><?php echo e($approved); ?>/<?php echo e($total); ?> milestones · <?php echo e($progress); ?>%</span>
</div>


<?php if($milestones->count()): ?>
<div class="ms-list">
    <?php $__currentLoopData = $milestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="ms-item">
        <div class="ms-top">
            <div class="ms-order <?php echo e($ms->status); ?>"><?php echo e($ms->order); ?></div>
            <span class="ms-title"><?php echo e($ms->title); ?></span>
            <span class="ms-badge <?php echo e($ms->status); ?>"><?php echo e(str_replace('-', ' ', ucfirst($ms->status))); ?></span>
            <?php if($ms->due_date): ?>
                <span class="ms-due">Due <?php echo e($ms->due_date->format('M d')); ?></span>
            <?php endif; ?>
        </div>
        <?php if($ms->description): ?>
            <p class="ms-desc"><?php echo e($ms->description); ?></p>
        <?php endif; ?>

        
        <?php if($ms->creator): ?>
        <div class="ms-creator">
            <div class="ms-creator-av" style="background:linear-gradient(135deg,<?php echo e($ms->creator->avatar_color_1 ?? '#6c3ce9'); ?>,<?php echo e($ms->creator->avatar_color_2 ?? '#ff4d94'); ?>)"><?php echo e(strtoupper(substr($ms->creator->name ?? 'U', 0, 1))); ?></div>
            <?php if($ms->creator): ?>
                <a href="<?php echo e(route('creators.show', $ms->creator)); ?>" class="ms-creator-name" style="text-decoration:none"><?php echo e($ms->creator->name); ?></a>
            <?php else: ?>
                <span class="ms-creator-name">Unassigned</span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        
        <?php if(($ms->status === 'submitted' || $ms->status === 'approved') && ($ms->delivery_url || $ms->delivery_file || $ms->delivery_notes)): ?>
        <div class="ms-delivery">
            <?php if($ms->delivery_url): ?>
            <p>🔗 <a href="<?php echo e($ms->delivery_url); ?>" target="_blank"><?php echo e($ms->delivery_url); ?></a></p>
            <?php endif; ?>
            <?php if($ms->delivery_file): ?>
            <p>📎 <a href="<?php echo e(asset('storage/' . $ms->delivery_file)); ?>" target="_blank">⬇ <?php echo e($ms->delivery_file_name ?? 'Download file'); ?></a></p>
            <?php endif; ?>
            <?php if($ms->delivery_notes): ?>
            <p style="margin-top:4px;color:var(--ink-soft)"><?php echo e($ms->delivery_notes); ?></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        
        <?php if($ms->status === 'revision' && $ms->revision_notes): ?>
        <div class="ms-revision-note">
            <p>📝 <strong>Revision requested:</strong> <?php echo e($ms->revision_notes); ?></p>
        </div>
        <?php endif; ?>

        
        <div class="ms-actions">
            <?php if($ms->status === 'submitted'): ?>
                <button class="ms-btn ms-btn-approve" onclick="openReviewModal(<?php echo e($ms->id); ?>, '<?php echo e(addslashes($ms->title)); ?>', 'approved')">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Approve
                </button>
                <button class="ms-btn ms-btn-revision" onclick="openReviewModal(<?php echo e($ms->id); ?>, '<?php echo e(addslashes($ms->title)); ?>', 'revision')">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/></svg>
                    Request Revision
                </button>
            <?php endif; ?>
            <?php if($ms->status !== 'approved' && $ms->status !== 'submitted'): ?>
                <form method="POST" action="<?php echo e(route('brand.milestones.delete', $ms->id)); ?>" onsubmit="return confirm('Delete this milestone?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="ms-btn ms-btn-delete">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Delete
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php else: ?>
<div style="text-align:center;padding:40px;color:var(--ink-soft)">
    <p style="margin:0 0 8px">No milestones yet. Add the first one below!</p>
</div>
<?php endif; ?>


<?php
    $deliveries = \App\Models\Delivery::where('campaign_id', $campaign->id)->with('creator')->latest()->get();
?>
<div style="margin-top:24px;padding:20px;border:1px solid var(--line);border-radius:14px;background:var(--paper)">
    <h4 style="font-family:var(--font-display);font-weight:700;font-size:1rem;margin:0 0 14px">📤 Work Delivered by Creator <span style="font-weight:400;font-size:0.75rem;color:var(--ink-soft)">(<?php echo e($deliveries->count()); ?>)</span></h4>
    <?php if($deliveries->count()): ?>
        <div style="display:flex;flex-direction:column;gap:10px">
            <?php $__currentLoopData = $deliveries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--paper-2);border-radius:10px;border:1px solid var(--line);flex-wrap:wrap">
                <span style="font-size:1.3rem">📎</span>
                <div style="flex:1;min-width:180px">
                    <a href="<?php echo e(asset('storage/' . $dl->file_path)); ?>" target="_blank" style="font-weight:600;font-size:0.9rem;color:var(--violet);text-decoration:none;word-break:break-all"><?php echo e($dl->file_name); ?></a>
                    <p style="margin:2px 0 0;font-size:0.75rem;color:var(--ink-soft)">
                        by
                        <?php if($dl->creator): ?>
                            <a href="<?php echo e(route('creators.show', $dl->creator)); ?>" style="color:var(--ink-soft);font-weight:600;text-decoration:none"><?php echo e($dl->creator->name); ?></a>
                        <?php else: ?>
                            Creator
                        <?php endif; ?>
                        · <?php echo e($dl->sizeHuman()); ?> · <?php echo e($dl->created_at->format('M d, h:i A')); ?>

                        <?php if($dl->milestone_id): ?> · for milestone: <?php echo e($dl->milestone->title ?? ''); ?> <?php endif; ?>
                    </p>
                    <?php if($dl->note): ?><p style="margin:4px 0 0;font-size:0.82rem;color:var(--ink-soft)">💬 <?php echo e($dl->note); ?></p><?php endif; ?>
                </div>
                <a href="<?php echo e(asset('storage/' . $dl->file_path)); ?>" download="<?php echo e($dl->file_name); ?>" class="ms-btn ms-btn-approve" style="text-decoration:none">⬇ Download</a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">The creator hasn't uploaded any work yet. You'll get a 🔔 notification the moment they do.</p>
    <?php endif; ?>
</div>


<?php if($reviewCreator): ?>
<div class="card" style="margin-top:24px">
    <h4 style="font-family:var(--font-display);font-weight:700;font-size:1rem;margin:0 0 6px">⭐ Review <?php echo e($reviewCreator->name); ?></h4>
    <p style="font-size:0.8rem;color:var(--ink-soft);margin:0 0 16px">Reviews appear on the creator's card and update their rating.</p>

    <?php if($existingReview): ?>
        <div style="padding:14px 16px;background:var(--paper-2);border-radius:12px">
            <p style="margin:0 0 4px;color:#f59e0b;font-size:1rem;letter-spacing:2px">
                <?php echo e(str_repeat('★', $existingReview->rating)); ?><span style="color:var(--line)"><?php echo e(str_repeat('★', 5 - $existingReview->rating)); ?></span>
            </p>
            <?php if($existingReview->comment): ?>
                <p style="margin:0 0 6px;font-size:0.88rem"><?php echo e($existingReview->comment); ?></p>
            <?php endif; ?>
            <p style="margin:0;font-size:0.72rem;color:var(--ink-soft)">Reviewed <?php echo e($existingReview->created_at->diffForHumans()); ?></p>
        </div>
    <?php elseif($campaign->isWorkApproved()): ?>
        <form method="POST" action="<?php echo e(route('brand.campaigns.review', $campaign)); ?>">
            <?php echo csrf_field(); ?>
            <?php $__errorArgs = ['review'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p style="font-size:0.82rem;color:#ef4444;margin:0 0 10px"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <label style="display:block;font-size:0.8rem;font-weight:600;margin-bottom:6px">Rating</label>
            <select name="rating" required style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem;margin-bottom:12px">
                <option value="5">★★★★★ — Excellent</option>
                <option value="4">★★★★☆ — Good</option>
                <option value="3">★★★☆☆ — Okay</option>
                <option value="2">★★☆☆☆ — Poor</option>
                <option value="1">★☆☆☆☆ — Bad</option>
            </select>
            <label style="display:block;font-size:0.8rem;font-weight:600;margin-bottom:6px">Comment (optional)</label>
            <textarea name="comment" maxlength="1000" placeholder="How was the collaboration?" style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem;font-family:inherit;min-height:80px;resize:vertical;margin-bottom:12px"></textarea>
            <button type="submit" class="btn btn-primary" style="padding:10px 20px">Submit review</button>
        </form>
    <?php else: ?>
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">Approve the finished work to leave a review.</p>
    <?php endif; ?>
</div>
<?php endif; ?>


<div class="ms-add-form">
    <h4>+ Add Milestone</h4>
    <form method="POST" action="<?php echo e(route('brand.milestones.store')); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="campaign_id" value="<?php echo e($campaign->id); ?>">
        <label>Title *</label>
        <input type="text" name="title" placeholder="e.g., First Draft, Final Delivery, Logo Concepts" required>
        <label>Description</label>
        <textarea name="description" placeholder="What should the creator deliver for this milestone?"></textarea>
        <label>Due Date</label>
        <input type="date" name="due_date">
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
            <button type="submit" class="ms-btn ms-btn-approve">Add Milestone</button>
        </div>
    </form>
</div>


<div class="ms-modal-overlay" id="reviewModal">
    <div class="ms-modal-box">
        <h3 id="reviewModalTitle">Review Work</h3>
        <form method="POST" id="reviewForm" action="">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="status" id="reviewStatus" value="">
            <textarea name="revision_notes" id="revisionNotes" placeholder="Explain what needs to be changed... (optional for approval, required for revision)" style="display:none"></textarea>
            <div class="ms-modal-actions">
                <button type="button" class="ms-btn ms-btn-delete" onclick="closeReviewModal()">Cancel</button>
                <button type="submit" class="ms-btn" id="reviewSubmitBtn">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
function openReviewModal(msId, title, status) {
    document.getElementById('reviewModalTitle').textContent = status === 'approved' ? '✅ Approve: ' + title : '🔄 Revision: ' + title;
    document.getElementById('reviewForm').action = '/brand/milestones/' + msId + '/review';
    document.getElementById('reviewStatus').value = status;

    const notesField = document.getElementById('revisionNotes');
    const submitBtn = document.getElementById('reviewSubmitBtn');

    if (status === 'revision') {
        notesField.style.display = 'block';
        notesField.required = true;
        submitBtn.className = 'ms-btn ms-btn-revision';
        submitBtn.textContent = 'Request Revision';
    } else {
        notesField.style.display = 'none';
        notesField.required = false;
        submitBtn.className = 'ms-btn ms-btn-approve';
        submitBtn.textContent = 'Approve Milestone';
    }

    document.getElementById('reviewModal').classList.add('open');
}

function closeReviewModal() {
    document.getElementById('reviewModal').classList.remove('open');
}

document.getElementById('reviewModal')?.addEventListener('click', (e) => {
    if (e.target === e.currentTarget) closeReviewModal();
});
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeReviewModal(); });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\startup\milestones.blade.php ENDPATH**/ ?>