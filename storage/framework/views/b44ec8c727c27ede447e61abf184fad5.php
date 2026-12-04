<?php $__env->startSection('title', 'Company Profile — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Company Profile'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p style="margin:0"><?php echo e($error); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>

<div class="card" style="max-width:640px">
    <div class="card-header"><h3 class="card-title">Brand Details</h3></div>

    <form method="POST" action="<?php echo e(route('brand.profile.update')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div style="display:flex;align-items:center;gap:20px;margin-bottom:28px">
            <div style="width:80px;height:80px;border-radius:18px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,<?php echo e($user->avatar_color_1); ?>,<?php echo e($user->avatar_color_2); ?>);display:grid;place-items:center">
                <?php if($user->avatar): ?>
                    <img src="<?php echo e(asset('storage/' . $user->avatar)); ?>" alt="<?php echo e($user->name); ?>" style="width:100%;height:100%;object-fit:cover">
                <?php else: ?>
                    <span style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff"><?php echo e($user->getAvatarInitial()); ?></span>
                <?php endif; ?>
            </div>
            <div>
                <p style="font-weight:600;font-size:0.9rem;margin-bottom:4px">Company Logo</p>
                <p style="font-size:0.78rem;color:var(--ink-soft);margin-bottom:8px">JPG, PNG or WebP. Max 2MB.</p>
                <input type="file" name="avatar" accept="image/*" style="font-size:0.78rem">
                <?php if($user->avatar): ?>
                    <label style="display:flex;align-items:center;gap:6px;font-size:0.75rem;color:var(--ink-soft);margin-top:8px">
                        <input type="checkbox" name="remove_avatar" value="1"> Remove current logo
                    </label>
                <?php endif; ?>
            </div>
        </div>

        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Your Name</label>
            <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Company Name</label>
            <input type="text" name="company_name" value="<?php echo e(old('company_name', $user->company_name)); ?>" placeholder="e.g. FinLeap"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Company Stage</label>
            <?php $stage = old('company_stage', $user->company_stage); ?>
            <select name="company_stage" style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                <option value="">Select stage...</option>
                <?php $__currentLoopData = ['idea' => 'Idea', 'bootstrapped' => 'Bootstrapped', 'seed' => 'Seed', 'series-a' => 'Series A', 'series-b' => 'Series B+', 'agency' => 'Agency']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php echo e($stage === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($stage && ! in_array($stage, ['idea', 'bootstrapped', 'seed', 'series-a', 'series-b', 'agency'])): ?>
                    <option value="<?php echo e($stage); ?>" selected><?php echo e(ucfirst($stage)); ?></option>
                <?php endif; ?>
            </select>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Phone</label>
                <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" placeholder="9876543210" maxlength="10" inputmode="numeric" pattern="[6-9][0-9]{9}"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            </div>
            <div>
                <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Pincode</label>
                <input type="text" name="pincode" value="<?php echo e(old('pincode', $user->pincode)); ?>" placeholder="400001" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                    style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            </div>
        </div>

        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Location</label>
            <input type="text" name="location" value="<?php echo e(old('location', $user->location)); ?>" placeholder="e.g. Bengaluru, India"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        <div style="margin-bottom:24px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">About the Company</label>
            <textarea name="bio" rows="4" maxlength="1000" placeholder="What does your startup build? What kind of creative work do you hire for?"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem;font-family:inherit;resize:vertical"><?php echo e(old('bio', $user->bio)); ?></textarea>
        </div>

        <div style="margin-bottom:24px;padding:16px;background:var(--paper);border-radius:12px">
            <p style="font-weight:600;font-size:0.85rem;margin:0 0 12px">Social &amp; Company Links</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <?php $__currentLoopData = [
                    'website' => 'Website',
                    'instagram' => 'Instagram',
                    'twitter' => 'X / Twitter',
                    'linkedin' => 'LinkedIn',
                    'youtube' => 'YouTube',
                    'facebook' => 'Facebook',
                    'tiktok' => 'TikTok',
                    'behance' => 'Behance',
                    'dribbble' => 'Dribbble',
                    'github' => 'GitHub',
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:4px"><?php echo e($label); ?></label>
                        <input type="url" name="<?php echo e($field); ?>" value="<?php echo e(old($field, $user->{$field})); ?>" placeholder="https://..."
                            style="width:100%;padding:10px 14px;border-radius:10px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.85rem">
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">Save Profile →</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\startup\profile.blade.php ENDPATH**/ ?>