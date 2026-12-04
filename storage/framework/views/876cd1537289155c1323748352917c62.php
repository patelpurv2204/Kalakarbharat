<?php $__env->startSection('title', 'My Card — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'My Card'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:20px"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:20px">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p style="margin:0"><?php echo e($error); ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>

<div class="card" style="max-width:640px">
    <div class="card-header">
        <h3 class="card-title">Creator Profile</h3>
        <a href="<?php echo e(route('creators.show', $user)); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">View public card →</a>
    </div>

    <form method="POST" action="<?php echo e(route('creator.profile.update')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        
        <div style="display:flex;align-items:center;gap:20px;margin-bottom:28px">
            <div id="avatarPreview" style="width:80px;height:80px;border-radius:18px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,<?php echo e($user->avatar_color_1); ?>,<?php echo e($user->avatar_color_2); ?>);display:grid;place-items:center;position:relative;cursor:pointer" onclick="document.getElementById('avatarInput').click()">
                <?php if($user->avatar): ?>
                    <img src="<?php echo e(asset('storage/' . $user->avatar)); ?>" alt="<?php echo e($user->name); ?>" style="width:100%;height:100%;object-fit:cover">
                <?php else: ?>
                    <span style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff"><?php echo e($user->getAvatarInitial()); ?></span>
                <?php endif; ?>
                <div style="position:absolute;inset:0;background:rgba(0,0,0,0.4);display:grid;place-items:center;opacity:0;transition:opacity 0.2s" id="avatarOverlay">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                </div>
            </div>
            <div>
                <p style="font-weight:600;font-size:0.9rem;margin-bottom:4px">Profile Photo</p>
                <p style="font-size:0.78rem;color:var(--ink-soft);margin-bottom:8px">JPG, PNG or WebP. Max 2MB.</p>
                <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none" onchange="previewAvatar(this)">
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('avatarInput').click()">Upload Photo</button>

                
                <div style="display:flex;gap:8px;margin-top:10px;flex-wrap:wrap">
                    <span style="font-size:0.72rem;color:var(--ink-soft);margin-right:4px;align-self:center">Try:</span>
                    <?php $examples = [
                        ['initial' => 'RD', 'c1' => '#6C3CE9', 'c2' => '#FF6B9D', 'craft' => 'Illustration'],
                        ['initial' => 'AS', 'c1' => '#FF6B9D', 'c2' => '#FFC947', 'craft' => 'Animation'],
                        ['initial' => 'KN', 'c1' => '#22C55E', 'c2' => '#06B6D4', 'craft' => 'UI/UX'],
                        ['initial' => 'PS', 'c1' => '#F59E0B', 'c2' => '#EF4444', 'craft' => 'Writing'],
                        ['initial' => 'RK', 'c1' => '#EC4899', 'c2' => '#8B5CF6', 'craft' => 'Photo'],
                    ]; ?>
                    <?php $__currentLoopData = $examples; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="width:36px;height:36px;border-radius:10px;overflow:hidden;flex-shrink:0;cursor:pointer;border:2px solid transparent;transition:border-color 0.2s;display:grid;place-items:center;background:linear-gradient(135deg,<?php echo e($ex['c1']); ?>,<?php echo e($ex['c2']); ?>);align-self:center" title="Example: <?php echo e($ex['craft']); ?>" onclick="setExampleAvatar('<?php echo e($ex['initial']); ?>','<?php echo e($ex['c1']); ?>','<?php echo e($ex['c2']); ?>')">
                            <span style="font-family:var(--font-display);font-weight:800;font-size:0.7rem;color:#fff"><?php echo e($ex['initial']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if($user->avatar): ?>
                    <button type="button" class="btn btn-ghost btn-sm" style="color:var(--danger)" onclick="document.getElementById('removeAvatar').value='1';document.getElementById('avatarPreview').innerHTML='<span style=&quot;font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff&quot;><?php echo e($user->getAvatarInitial()); ?></span>'">Remove</button>
                <?php endif; ?>
            </div>
            <input type="hidden" name="remove_avatar" id="removeAvatar" value="0">
        </div>

        
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Name</label>
            <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Phone</label>
            <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" placeholder="9876543210" maxlength="10" inputmode="numeric" pattern="[6-9][0-9]{9}"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            <p style="font-size:0.72rem;color:var(--ink-soft);margin-top:4px">Only the platform can see your phone number.</p>
        </div>

        
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Craft</label>
            <?php
                $selectedCraft = old('craft', $user->craft);
                $categorySlugs = $categories->pluck('slug')->all();
            ?>
            <select name="craft" style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
                <option value="">Select your craft...</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->slug); ?>" <?php echo e($selectedCraft === $category->slug ? 'selected' : ''); ?>><?php echo e($category->icon ? $category->icon . ' ' : ''); ?><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($selectedCraft && ! in_array($selectedCraft, $categorySlugs)): ?>
                    <option value="<?php echo e($selectedCraft); ?>" selected><?php echo e(ucwords(str_replace('-', ' ', $selectedCraft))); ?></option>
                <?php endif; ?>
            </select>
        </div>

        
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Location</label>
            <input type="text" name="location" value="<?php echo e(old('location', $user->location)); ?>" placeholder="e.g. Mumbai, India"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
        </div>

        
        <div style="margin-bottom:16px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Pincode</label>
            <input type="text" name="pincode" value="<?php echo e(old('pincode', $user->pincode)); ?>" placeholder="e.g. 400001" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem">
            <p style="font-size:0.72rem;color:var(--ink-soft);margin-top:4px">Creators &amp; brands in your pincode see each other first.</p>
        </div>

        
        <div style="margin-bottom:24px">
            <label style="display:block;font-size:0.82rem;font-weight:600;margin-bottom:6px">Bio</label>
            <textarea name="bio" rows="4" placeholder="Tell startups about your craft and experience..."
                style="width:100%;padding:12px 16px;border-radius:12px;border:1.5px solid var(--line);background:var(--paper-2);font-size:0.9rem;font-family:inherit;resize:vertical"><?php echo e(old('bio', $user->bio)); ?></textarea>
                    <p style="font-size:0.72rem;color:var(--ink-soft);margin-top:4px"><?php echo e(strlen($user->bio ?? '')); ?>/1000 characters</p>
    </div>

        
        <div style="margin-bottom:24px;padding:16px;background:var(--paper);border-radius:12px">
            <p style="font-weight:600;font-size:0.85rem;margin:0 0 12px">Social &amp; Portfolio Links</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <?php $__currentLoopData = [
                    'website' => 'Website / Portfolio',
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
            <p style="font-size:0.72rem;color:var(--ink-soft);margin-top:8px">Add the accounts you want brands to see. Links open in a new tab.</p>
        </div>

        
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:24px;padding:16px;background:var(--paper);border-radius:12px">
            <div style="text-align:center">
                <p style="font-family:var(--font-display);font-weight:800;font-size:1.2rem;color:var(--pink)">LV <?php echo e($user->level); ?></p>
                <p style="font-size:0.72rem;color:var(--ink-soft)">Level</p>
            </div>
            <div style="text-align:center">
                <p style="font-family:var(--font-display);font-weight:800;font-size:1.2rem;color:var(--violet)"><?php echo e($user->kaam_count); ?></p>
                <p style="font-size:0.72rem;color:var(--ink-soft)">Kaam</p>
            </div>
            <div style="text-align:center">
                <p style="font-family:var(--font-display);font-weight:800;font-size:1.2rem;color:var(--warning)"><?php echo e($user->rating); ?>★</p>
                <p style="font-size:0.72rem;color:var(--ink-soft)">Rating</p>
            </div>
        </div>

        
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">
            Save Profile →
        </button>
    </form>
</div>

<div class="card" style="max-width:640px;margin-top:20px">
    <div class="card-header">
        <h3 class="card-title">Reviews from Startups</h3>
        <span style="font-size:0.82rem;color:var(--ink-soft)"><?php echo e($reviews->count()); ?> review<?php echo e($reviews->count() === 1 ? '' : 's'); ?></span>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="padding:14px 0;border-bottom:1px solid var(--line)">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div>
                    <p style="font-weight:600;font-size:0.9rem;margin:0"><?php echo e($review->brand->name ?? 'Startup'); ?></p>
                    <p style="font-size:0.72rem;color:var(--ink-soft);margin:2px 0 0">
                        <?php echo e($review->campaign->title ?? 'Kaam'); ?> · <?php echo e($review->created_at->format('M d, Y')); ?>

                    </p>
                </div>
                <p style="margin:0;color:#f59e0b;font-size:1rem;letter-spacing:2px">
                    <?php echo e(str_repeat('★', $review->rating)); ?><span style="color:var(--line)"><?php echo e(str_repeat('★', 5 - $review->rating)); ?></span>
                </p>
            </div>
            <?php if($review->comment): ?>
                <p style="font-size:0.86rem;color:var(--ink-soft);line-height:1.6;margin:8px 0 0"><?php echo e($review->comment); ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="font-size:0.85rem;color:var(--ink-soft);margin:0">No reviews yet. Finish a kaam and your startup can review you here.</p>
    <?php endif; ?>
</div>

<style>
    #avatarPreview:hover #avatarOverlay { opacity: 1; }
</style>

<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').innerHTML =
                '<img src="' + e.target.result + '" alt="Avatar" style="width:100%;height:100%;object-fit:cover">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function setExampleAvatar(initial, c1, c2) {
    document.getElementById('avatarPreview').innerHTML =
        '<span style="font-family:var(--font-display);font-weight:800;font-size:1.6rem;color:#fff">' + initial + '</span>';
    document.getElementById('avatarPreview').style.background =
        'linear-gradient(135deg,' + c1 + ',' + c2 + ')';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\creator\profile.blade.php ENDPATH**/ ?>