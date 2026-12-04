<?php $__env->startSection('title', 'Projects — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'My Projects'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .project-card { border-radius: 16px; overflow: hidden; margin-bottom: 24px; border: 1px solid var(--line); background: var(--paper); }
    .project-header { padding: 20px 24px; display: flex; align-items: center; gap: 16px; border-bottom: 1px solid var(--line); }
    .project-header-info { flex: 1; }
    .project-header-info h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.05rem; margin: 0 0 4px; }
    .project-header-info p { font-size: 0.78rem; color: var(--ink-soft); margin: 0; }
    .project-stats { display: flex; gap: 16px; flex-wrap: wrap; }
    .project-stat { padding: 4px 10px; border-radius: 8px; font-size: 0.72rem; font-weight: 600; background: var(--paper-2); color: var(--ink-soft); }
    .project-body { padding: 20px 24px; }

    /* Milestones */
    .milestone-list { display: flex; flex-direction: column; gap: 12px; }
    .milestone-item { border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; transition: all 0.15s; }
    .milestone-item:hover { border-color: var(--violet); }
    .milestone-top { display: flex; align-items: center; gap: 12px; }
    .milestone-order { width: 28px; height: 28px; border-radius: 8px; display: grid; place-items: center; font-weight: 700; font-size: 0.75rem; color: #fff; flex-shrink: 0; }
    .milestone-order.pending { background: var(--ink-soft); }
    .milestone-order.in-progress { background: var(--violet); }
    .milestone-order.submitted { background: #f59e0b; }
    .milestone-order.approved { background: #22c55e; }
    .milestone-order.revision { background: #ef4444; }
    .milestone-title { flex: 1; font-weight: 600; font-size: 0.92rem; }
    .milestone-due { font-size: 0.72rem; color: var(--ink-soft); white-space: nowrap; }
    .milestone-desc { font-size: 0.82rem; color: var(--ink-soft); margin: 8px 0 0 40px; line-height: 1.5; }
    .milestone-delivery { margin: 10px 0 0 40px; padding: 10px 14px; background: var(--paper-2); border-radius: 10px; border-left: 3px solid var(--violet); }
    .milestone-delivery p { margin: 0; font-size: 0.8rem; }
    .milestone-delivery a { color: var(--violet); font-weight: 600; word-break: break-all; }
    .milestone-actions { display: flex; gap: 8px; margin-top: 10px; margin-left: 40px; flex-wrap: wrap; }
    .milestone-btn { padding: 7px 14px; border-radius: 8px; font-size: 0.78rem; font-weight: 600; border: none; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: all 0.12s; }
    .milestone-btn:hover { transform: translateY(-1px); }
    .btn-start { background: var(--violet); color: #fff; }
    .btn-submit { background: #f59e0b; color: #fff; }
    .btn-revision { background: #ef4444; color: #fff; }
    .btn-delete { background: none; color: var(--ink-soft); border: 1px solid var(--line); }
    .btn-delete:hover { color: #ef4444; border-color: #ef4444; }

    /* Status badges */
    .status-badge { padding: 4px 10px; border-radius: 8px; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; }
    .status-pending { background: rgba(107,114,128,0.1); color: #6b7280; }
    .status-in-progress { background: rgba(108,60,233,0.1); color: var(--violet); }
    .status-submitted { background: rgba(245,158,11,0.1); color: #d97706; }
    .status-approved { background: rgba(34,197,94,0.1); color: #16a34a; }
    .status-revision { background: rgba(239,68,68,0.1); color: #dc2626; }

    /* Progress bar */
    .progress-bar { height: 6px; border-radius: 3px; background: var(--line); margin: 12px 0; overflow: hidden; }
    .progress-fill { height: 100%; border-radius: 3px; transition: width 0.4s ease; }

    /* Submit modal */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; display: none; align-items: center; justify-content: center; }
    .modal-overlay.open { display: flex; }
    .modal-box { background: var(--paper); border-radius: 16px; padding: 28px; width: 90%; max-width: 480px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); animation: modalSlideIn 0.2s ease-out; }
    @keyframes modalSlideIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .modal-box h3 { font-family: var(--font-display); font-weight: 700; font-size: 1.1rem; margin: 0 0 16px; }
    .modal-box input, .modal-box textarea { width: 100%; padding: 10px 14px; border-radius: 10px; border: 1.5px solid var(--line); background: var(--paper-2); color: var(--ink); font-size: 0.88rem; outline: none; margin-bottom: 12px; font-family: inherit; }
    .modal-box input:focus, .modal-box textarea:focus { border-color: var(--violet); }
    .modal-box textarea { min-height: 80px; resize: vertical; }
    .modal-actions { display: flex; gap: 8px; justify-content: flex-end; margin-top: 8px; }

    /* Add milestone form */
    .add-milestone-form { display: none; padding: 16px 18px; border: 2px dashed var(--violet); border-radius: 12px; margin-top: 12px; }
    .add-milestone-form.open { display: block; }
    .add-milestone-form input, .add-milestone-form textarea { width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid var(--line); background: var(--paper); color: var(--ink); font-size: 0.85rem; outline: none; margin-bottom: 8px; font-family: inherit; }
    .add-milestone-form textarea { min-height: 50px; resize: vertical; }

    .empty-projects { text-align: center; padding: 60px 24px; }
    .empty-projects-icon { font-size: 3rem; margin-bottom: 12px; opacity: 0.3; }

    .revision-note { margin: 8px 0 0 40px; padding: 10px 14px; background: rgba(239,68,68,0.06); border-left: 3px solid #ef4444; border-radius: 0 10px 10px 0; }
    .revision-note p { margin: 0; font-size: 0.8rem; color: #dc2626; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php if($activeProjects->count()): ?>
    <?php $__currentLoopData = $activeProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $app): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $campaign = $app->campaign;
            $brand = $campaign->brand;
            $campaignMilestones = $milestonesByCampaign->get($campaign->id, collect());
            $approved = $campaignMilestones->where('status', 'approved')->count();
            $total = $campaignMilestones->count();
            $progress = $total > 0 ? round(($approved / $total) * 100) : 0;
            $progressColor = $progress >= 100 ? '#22c55e' : ($progress >= 50 ? '#f59e0b' : 'var(--violet)');
        ?>
        <div class="project-card">
            <div class="project-header">
                <?php if($brand->avatar): ?>
                    <img src="<?php echo e(asset('storage/' . $brand->avatar)); ?>" alt="" style="width:48px;height:48px;border-radius:14px;object-fit:cover;flex-shrink:0">
                <?php else: ?>
                    <div style="width:48px;height:48px;border-radius:14px;display:grid;place-items:center;font-weight:700;font-size:1rem;color:#fff;flex-shrink:0;background:linear-gradient(135deg, <?php echo e($brand->avatar_color_1 ?? '#6c3ce9'); ?>, <?php echo e($brand->avatar_color_2 ?? '#ff4d94'); ?>)">
                        <?php echo e(strtoupper(substr($brand->name ?? 'B', 0, 2))); ?>

                    </div>
                <?php endif; ?>
                <div class="project-header-info">
                    <h3><?php echo e($campaign->title); ?></h3>
                    <p style="display:flex;align-items:center;gap:8px;flex-wrap:wrap"><?php echo e($brand->name ?? 'Brand'); ?> · ₹<?php echo e(number_format($campaign->budget)); ?> · Due <?php echo e($campaign->deadline ? $campaign->deadline->format('M d, Y') : 'TBD'); ?> <?php if (isset($component)) { $__componentOriginaleb96935c58f9057bbf57d0243e98abbd = $component; } ?>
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
                </div>
                <div class="project-stats">
                    <span class="project-stat"><?php echo e($approved); ?>/<?php echo e($total); ?> milestones</span>
                    <span class="project-stat"><?php echo e($progress); ?>% done</span>
                    <button type="button" class="milestone-btn btn-start" style="background:var(--violet)" onclick="openUploadModal(<?php echo e($campaign->id); ?>, '<?php echo e(addslashes($campaign->title)); ?>')">📤 Upload Work</button>
                </div>
            </div>
            <div class="project-body">
                
                <?php if($total > 0): ?>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:<?php echo e($progress); ?>%;background:<?php echo e($progressColor); ?>"></div>
                </div>
                <?php endif; ?>

                
                <?php if($campaignMilestones->count()): ?>
                <div class="milestone-list">
                    <?php $__currentLoopData = $campaignMilestones->sortBy('order'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="milestone-item" data-id="<?php echo e($ms->id); ?>">
                        <div class="milestone-top">
                            <div class="milestone-order <?php echo e($ms->status); ?>"><?php echo e($ms->order); ?></div>
                            <span class="milestone-title"><?php echo e($ms->title); ?></span>
                            <span class="status-badge status-<?php echo e($ms->status); ?>"><?php echo e(str_replace('-', ' ', ucfirst($ms->status))); ?></span>
                            <?php if($ms->due_date): ?>
                                <span class="milestone-due">Due <?php echo e($ms->due_date->format('M d')); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if($ms->description): ?>
                            <p class="milestone-desc"><?php echo e($ms->description); ?></p>
                        <?php endif; ?>

                        
                        <?php if($ms->status === 'revision' && $ms->revision_notes): ?>
                        <div class="revision-note">
                            <p>📝 <strong>Revision requested:</strong> <?php echo e($ms->revision_notes); ?></p>
                        </div>
                        <?php endif; ?>

                        
                        <?php if($ms->status === 'submitted' || $ms->status === 'approved'): ?>
                        <?php if($ms->delivery_url || $ms->delivery_file || $ms->delivery_notes): ?>
                        <div class="milestone-delivery">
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
                        <?php endif; ?>

                        
                        <div class="milestone-actions">
                            <?php if($ms->status === 'pending'): ?>
                                <form method="POST" action="<?php echo e(route('creator.milestones.update', $ms->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="status" value="in-progress">
                                    <button type="submit" class="milestone-btn btn-start">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                        Start Working
                                    </button>
                                </form>
                            <?php elseif($ms->status === 'in-progress'): ?>
                                <button class="milestone-btn btn-submit" onclick="openSubmitModal(<?php echo e($ms->id); ?>, '<?php echo e(addslashes($ms->title)); ?>')">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 2L11 13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                    Submit Work
                                </button>
                            <?php elseif($ms->status === 'revision'): ?>
                                <button class="milestone-btn btn-submit" onclick="openSubmitModal(<?php echo e($ms->id); ?>, '<?php echo e(addslashes($ms->title)); ?>')">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 1l4 4-4 4"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/></svg>
                                    Re-submit
                                </button>
                            <?php endif; ?>

                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php else: ?>
                <div style="text-align:center;padding:24px;color:var(--ink-soft)">
                    <p style="margin:0 0 8px">No milestones yet. Break your project into steps!</p>
                </div>
                <?php endif; ?>

                
                <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--line)">
                    <p style="font-family:var(--font-display);font-weight:700;font-size:0.85rem;margin:0 0 10px">📤 Uploaded Work <span style="font-weight:400;color:var(--ink-soft);font-size:0.75rem">— sent to the startup</span></p>
                    <?php $projectDeliveries = $deliveriesByCampaign->get($campaign->id, collect()); ?>
                    <?php if($projectDeliveries->count()): ?>
                        <div style="display:flex;flex-direction:column;gap:8px">
                            <?php $__currentLoopData = $projectDeliveries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:var(--paper-2);border-radius:10px;border:1px solid var(--line);flex-wrap:wrap">
                                <span style="font-size:1.1rem">📎</span>
                                <div style="flex:1;min-width:160px">
                                    <a href="<?php echo e(asset('storage/' . $dl->file_path)); ?>" target="_blank" style="font-weight:600;font-size:0.85rem;color:var(--violet);text-decoration:none;word-break:break-all"><?php echo e($dl->file_name); ?></a>
                                    <p style="margin:2px 0 0;font-size:0.72rem;color:var(--ink-soft)"><?php echo e($dl->sizeHuman()); ?> · <?php echo e($dl->created_at->format('M d, h:i A')); ?> <?php if($dl->seen_at): ?> · 👁️ seen <?php endif; ?></p>
                                    <?php if($dl->note): ?><p style="margin:4px 0 0;font-size:0.8rem;color:var(--ink-soft)">💬 <?php echo e($dl->note); ?></p><?php endif; ?>
                                </div>
                                <span class="status-badge status-<?php echo e($dl->status === 'sent' ? 'in-progress' : ($dl->status === 'approved' ? 'approved' : 'submitted')); ?>"><?php echo e(ucfirst($dl->status)); ?></span>
                                <form method="POST" action="<?php echo e(route('creator.deliveries.delete', $dl)); ?>" onsubmit="return confirm('Delete this upload?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="milestone-btn btn-delete" title="Delete upload">✕</button>
                                </form>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p style="font-size:0.8rem;color:var(--ink-soft);margin:0">Nothing uploaded yet — use the 📤 Upload Work button to send your files to the startup.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <div class="empty-projects">
        <div class="empty-projects-icon">🏗️</div>
        <h3 style="font-family:var(--font-display);font-weight:700;margin:0 0 8px">No active projects</h3>
        <p style="color:var(--ink-soft);margin:0 0 20px">When a brand hires you, your projects will appear here.</p>
        <a href="<?php echo e(route('campaigns.index')); ?>" class="btn btn-primary">Browse Kaam</a>
    </div>
<?php endif; ?>


<div class="modal-overlay" id="uploadModal">
    <div class="modal-box">
        <h3>📤 Upload Your Work</h3>
        <p style="font-size:0.82rem;color:var(--ink-soft);margin:0 0 16px">Project: <strong id="uploadProjectTitle"></strong></p>
        <form method="POST" id="uploadForm" action="" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <label style="font-size:0.78rem;font-weight:600;color:var(--ink-soft);display:block;margin-bottom:4px">Your file <span style="font-weight:400">(max 20MB)</span> *</label>
            <input type="file" name="work_file" required accept=".pdf,.zip,.psd,.ai,.fig,.png,.jpg,.jpeg,.gif,.mp4,.mov,.mp3,.wav,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.sketch,.xd,.svg" style="margin-bottom:12px">
            <label style="font-size:0.78rem;font-weight:600;color:var(--ink-soft);display:block;margin-bottom:4px">Note for the startup</label>
            <textarea name="note" placeholder="What's included in this file? Any instructions for the brand..."></textarea>
            <div class="modal-actions">
                <button type="button" class="milestone-btn btn-delete" onclick="closeUploadModal()">Cancel</button>
                <button type="submit" class="milestone-btn btn-start">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Upload to Startup
                </button>
            </div>
        </form>
    </div>
</div>


<div class="modal-overlay" id="submitModal">
    <div class="modal-box">
        <h3>📦 Submit Your Work</h3>
        <p style="font-size:0.82rem;color:var(--ink-soft);margin:0 0 16px">Submitting: <strong id="modalMilestoneTitle"></strong></p>
        <form method="POST" id="submitForm" action="" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="status" value="submitted">
            <label style="font-size:0.78rem;font-weight:600;color:var(--ink-soft);display:block;margin-bottom:4px">Delivery Link <span style="font-weight:400;color:var(--ink-soft)">(optional if uploading a file)</span></label>
            <input type="url" name="delivery_url" placeholder="https://drive.google.com/... or Figma link">
            <label style="font-size:0.78rem;font-weight:600;color:var(--ink-soft);display:block;margin-bottom:4px">Or upload a file <span style="font-weight:400">(max 10MB)</span></label>
            <input type="file" name="delivery_file" accept=".pdf,.zip,.psd,.ai,.fig,.png,.jpg,.jpeg,.mp4,.doc,.docx">
            <label style="font-size:0.78rem;font-weight:600;color:var(--ink-soft);display:block;margin-bottom:4px">Notes for the brand</label>
            <textarea name="delivery_notes" placeholder="Describe what you've delivered, any instructions..."></textarea>
            <div class="modal-actions">
                <button type="button" class="milestone-btn btn-delete" onclick="closeSubmitModal()">Cancel</button>
                <button type="submit" class="milestone-btn btn-submit">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 2L11 13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Submit Work
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openUploadModal(campaignId, title) {
    document.getElementById('uploadProjectTitle').textContent = title;
    document.getElementById('uploadForm').action = '/creator/projects/' + campaignId + '/upload';
    document.getElementById('uploadModal').classList.add('open');
}

function closeUploadModal() {
    document.getElementById('uploadModal').classList.remove('open');
}

document.getElementById('uploadModal')?.addEventListener('click', (e) => {
    if (e.target === e.currentTarget) closeUploadModal();
});

function openSubmitModal(milestoneId, title) {
    document.getElementById('modalMilestoneTitle').textContent = title;
    document.getElementById('submitForm').action = '/creator/milestones/' + milestoneId;
    document.getElementById('submitModal').classList.add('open');
}

function closeSubmitModal() {
    document.getElementById('submitModal').classList.remove('open');
}

// Close modal on overlay click
document.getElementById('submitModal')?.addEventListener('click', (e) => {
    if (e.target === e.currentTarget) closeSubmitModal();
});

// Close modal on Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSubmitModal();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\creator\projects.blade.php ENDPATH**/ ?>