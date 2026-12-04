<?php $__env->startSection('title', 'Post Kaam — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Post Kaam'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:640px">
    <div class="card-header"><h3 class="card-title">Create a new Kaam listing</h3></div>
    <form method="POST" action="<?php echo e(route('brand.store')); ?>">
        <?php echo csrf_field(); ?>
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Title</label>
            <input type="text" name="title" required placeholder="e.g. Brand Identity for FinLeap"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
        </div>
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Description</label>
            <textarea name="description" rows="4" required placeholder="Describe the work needed..."
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-family:inherit;resize:vertical"></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Craft</label>
                <select name="craft" required style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
                    <option value="">Select a craft...</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->slug); ?>" <?php echo e(old('craft') === $category->slug ? 'selected' : ''); ?>><?php echo e($category->icon ? $category->icon . ' ' : ''); ?><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Budget (₹)</label>
                <input type="number" name="budget" required min="1000" placeholder="45000"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Deadline</label>
                <input type="date" name="deadline" required
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Tags (comma separated)</label>
                <input type="text" name="tags" placeholder="Logo, Brand Guidelines"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2)">
            </div>
        </div>
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Deliverables (one per line)</label>
            <textarea name="deliverables" rows="3" placeholder="Logo (primary + variations)&#10;Color palette&#10;Brand guidelines PDF"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-family:inherit;resize:vertical"></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">Post Kaam →</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\startup\post-campaign.blade.php ENDPATH**/ ?>