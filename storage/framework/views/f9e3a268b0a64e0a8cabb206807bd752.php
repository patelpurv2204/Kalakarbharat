<?php $__env->startSection('title', 'Join free — KalakarBharat'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:420px;width:100%;padding:32px">
    <div style="text-align:center;margin-bottom:20px">
        <a href="<?php echo e(route('home')); ?>" style="display:inline-flex;align-items:center;gap:10px;text-decoration:none">
            <span class="logo-mark" style="width:42px;height:42px;font-size:1.1rem">K</span>
            <span class="logo-text" style="font-size:1.1rem">Kalakar<em>Bharat</em></span>
        </a>
        <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.2rem;margin-top:18px">Join KalakarBharat 🎉</h2>
        <p style="color:var(--ink-soft);font-size:0.85rem;margin-top:4px">Pick your role to get started</p>
    </div>

    <?php if($errors->any()): ?>
        <div style="padding:10px 14px;border-radius:10px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.82rem;margin-bottom:16px">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p style="margin:0"><?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('register')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:18px" id="roleSwitcher">
            <label class="role-option active" onclick="selectRole(this, 'creator')" style="cursor:pointer;border:2px solid var(--violet);border-radius:12px;padding:14px;text-align:center;background:rgba(108,60,233,0.05);transition:all 0.2s">
                <input type="radio" name="role" value="creator" checked style="display:none">
                <div style="font-size:1.4rem;margin-bottom:4px">🎨</div>
                <div style="font-weight:700;font-size:0.85rem">Creator</div>
                <div style="font-size:0.68rem;color:var(--ink-soft)">Build your card</div>
            </label>
            <label class="role-option" onclick="selectRole(this, 'brand')" style="cursor:pointer;border:2px solid var(--line);border-radius:12px;padding:14px;text-align:center;transition:all 0.2s">
                <input type="radio" name="role" value="brand" style="display:none">
                <div style="font-size:1.4rem;margin-bottom:4px">🚀</div>
                <div style="font-weight:700;font-size:0.85rem">Startup</div>
                <div style="font-size:0.68rem;color:var(--ink-soft)">Post a kaam</div>
            </label>
        </div>
        <script>
        function selectRole(el, role) {
            document.querySelectorAll('.role-option').forEach(l => {
                l.style.borderColor = 'var(--line)';
                l.style.background = 'transparent';
                l.classList.remove('active');
            });
            el.style.borderColor = 'var(--violet)';
            el.style.background = 'rgba(108,60,233,0.05)';
            el.classList.add('active');
            el.querySelector('input[type=radio]').checked = true;
        }
        </script>

        <div style="margin-bottom:12px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Name</label>
            <input type="text" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Your name"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <div style="margin-bottom:12px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="you@example.com"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <div style="margin-bottom:12px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Mobile Number</label>
            <input type="tel" name="phone" value="<?php echo e(old('phone')); ?>" required placeholder="e.g. 9876543210" maxlength="10" inputmode="numeric" pattern="[6-9][0-9]{9}"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
            <p style="font-size:0.68rem;color:var(--ink-soft);margin-top:4px">10-digit Indian mobile number. We only use it for project updates.</p>
        </div>
        <div style="margin-bottom:12px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Pincode</label>
            <input type="text" name="pincode" value="<?php echo e(old('pincode')); ?>" required placeholder="e.g. 400001" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
            <p style="font-size:0.68rem;color:var(--ink-soft);margin-top:4px">Creators &amp; brands in your pincode see each other first.</p>
        </div>
        <div style="margin-bottom:12px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Password</label>
            <input type="password" name="password" required placeholder="Min 8 characters"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Confirm Password</label>
            <input type="password" name="password_confirmation" required placeholder="Repeat password"
                style="width:100%;padding:11px 14px;border-radius:10px;border:1.5px solid var(--line);font-size:0.88rem;background:var(--paper-2)">
        </div>

        
        <div style="margin-bottom:20px">
            <label style="display:block;font-size:0.78rem;font-weight:600;margin-bottom:5px;color:var(--ink-soft)">Profile Photo (optional)</label>
            <div style="display:flex;align-items:center;gap:12px">
                <div id="regAvatarPreview" style="width:64px;height:64px;border-radius:14px;overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,var(--violet),var(--pink));display:grid;place-items:center;position:relative;cursor:pointer" onclick="document.getElementById('regAvatarInput').click()">
                    <span style="font-family:var(--font-display);font-weight:800;font-size:1.4rem;color:#fff">+</span>
                    <div style="position:absolute;inset:0;background:rgba(0,0,0,0.4);display:grid;place-items:center;opacity:0;transition:opacity 0.2s">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    </div>
                </div>
                <div>
                    <input type="file" name="avatar" id="regAvatarInput" accept="image/*" style="display:none" onchange="previewRegAvatar(this)">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('regAvatarInput').click()">Upload Photo</button>
                    <p style="font-size:0.68rem;color:var(--ink-soft);margin-top:2px">JPG, PNG or WebP. Max 2MB.</p>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;font-weight:700">
            Create account →
        </button>
    </form>

    <div style="text-align:center;margin-top:16px;font-size:0.82rem;color:var(--ink-soft)">
        Already have an account? <a href="<?php echo e(route('login')); ?>" style="color:var(--violet);font-weight:600;text-decoration:none">Log in</a>
    </div>
</div>

<script>
function previewRegAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('regAvatarPreview');
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Avatar" style="width:100%;height:100%;object-fit:cover">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\auth\register.blade.php ENDPATH**/ ?>