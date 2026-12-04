<?php $__env->startSection('title', 'Manage Users — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Manage Users'); ?>

<?php $__env->startSection('head'); ?>
<style>
    .mu-row { background: var(--paper); border: 1px solid var(--line); border-radius: 14px; padding: 13px 16px; margin-bottom: 8px; }
    .mu-main { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .mu-who { display: flex; align-items: center; gap: 10px; min-width: 220px; }
    .mu-avatar { width: 34px; height: 34px; border-radius: 10px; object-fit: cover; flex-shrink: 0; }
    .mu-initial { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; color: #fff; font-weight: 700; font-size: 0.8rem; flex-shrink: 0; }
    .mu-name { font-weight: 600; color: var(--violet); text-decoration: none; font-size: 0.9rem; }
    .mu-email { font-size: 0.72rem; color: var(--ink-soft); }
    .mu-tags { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; font-size: 0.75rem; color: var(--ink-soft); }
    .mu-act { display: flex; gap: 6px; }
    .mu-more { margin-top: 8px; font-size: 0.78rem; }
    .mu-more summary { cursor: pointer; color: var(--violet); font-weight: 600; }
    .mu-forms { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
    .mu-forms form { display: flex; gap: 6px; align-items: center; }
    .mu-forms select { padding: 5px 8px; border-radius: 8px; border: 1px solid var(--line); background: var(--paper-2); font-size: 0.75rem; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $viewer = auth()->user(); ?>
<?php if(session('success')): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(34,197,94,0.08);color:var(--success);font-size:0.85rem;margin-bottom:16px"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
    <div style="padding:12px 16px;border-radius:12px;background:rgba(239,68,68,0.08);color:var(--danger);font-size:0.85rem;margin-bottom:16px"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<?php if($viewer->isSuperAdmin()): ?>
    <p style="font-size:0.8rem;color:var(--ink-soft);margin:0 0 14px">
        Open <strong>Admin controls</strong> on a person to make them an admin, change their role, demote them, or pick the pages they can see.
    </p>
<?php endif; ?>

<?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="mu-row">
    <div class="mu-main">
        <div class="mu-who">
            <?php if($u->avatar): ?>
                <img src="<?php echo e(asset('storage/' . $u->avatar)); ?>" alt="" class="mu-avatar">
            <?php else: ?>
                <div class="mu-initial" style="background:linear-gradient(135deg,<?php echo e($u->avatar_color_1); ?>,<?php echo e($u->avatar_color_2); ?>)"><?php echo e($u->getAvatarInitial()); ?></div>
            <?php endif; ?>
            <div>
                <a href="<?php echo e(route('admin.users.show', $u)); ?>" class="mu-name"><?php echo e($u->name); ?></a>
                <div class="mu-email"><?php echo e($u->email); ?></div>
            </div>
        </div>
        <div class="mu-tags">
            <span class="badge badge-<?php echo e($u->role === 'admin' ? 'danger' : ($u->role === 'brand' ? 'pink' : 'violet')); ?>"><?php echo e(ucfirst($u->role)); ?></span>
            <?php if($u->isAdmin()): ?>
                <span class="badge badge-violet"><?php echo e($u->adminRoleLabel()); ?></span>
            <?php endif; ?>
            <span><?php echo e($u->craft ?? '—'); ?></span>
            <span class="badge badge-<?php echo e($u->is_active ? 'success' : 'danger'); ?>"><?php echo e($u->is_active ? 'Active' : 'Suspended'); ?></span>
        </div>
        <div class="mu-act">
            <a href="<?php echo e(route('admin.users.show', $u)); ?>" class="btn btn-ghost btn-sm" style="text-decoration:none">View</a>
            <form method="POST" action="<?php echo e(route('admin.users.toggle', $u)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-ghost btn-sm" style="color:<?php echo e($u->is_active ? 'var(--danger)' : 'var(--success)'); ?>">
                    <?php echo e($u->is_active ? 'Suspend' : 'Activate'); ?>

                </button>
            </form>
        </div>
    </div>

    <?php if($viewer->isSuperAdmin() && $u->id !== $viewer->id): ?>
    <details class="mu-more">
        <summary>Admin controls</summary>
        <div class="mu-forms">
            <?php if($u->isAdmin()): ?>
                <form method="POST" action="<?php echo e(route('admin.users.admin-role', $u)); ?>">
                    <?php echo csrf_field(); ?>
                    <select name="admin_role">
                        <?php $__currentLoopData = \App\Models\User::ADMIN_ROLES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($value); ?>" <?php echo e($u->adminRole() === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button type="submit" class="btn btn-ghost btn-sm">Change role</button>
                </form>
                <a href="<?php echo e(route('admin.users.access', $u)); ?>" class="btn btn-primary btn-sm" style="text-decoration:none">Page access</a>
                <form method="POST" action="<?php echo e(route('admin.users.demote', $u)); ?>">
                    <?php echo csrf_field(); ?>
                    <select name="role">
                        <option value="creator">Creator</option>
                        <option value="brand">Brand</option>
                    </select>
                    <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)">Demote</button>
                </form>
            <?php else: ?>
                <form method="POST" action="<?php echo e(route('admin.users.promote', $u)); ?>">
                    <?php echo csrf_field(); ?>
                    <select name="admin_role">
                        <?php $__currentLoopData = \App\Models\User::ADMIN_ROLES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($value); ?>" <?php echo e($value === 'manager' ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button type="submit" class="btn btn-ghost btn-sm">Make admin</button>
                </form>
            <?php endif; ?>
        </div>
    </details>
    <?php endif; ?>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<div style="margin-top:12px"><?php echo e($users->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views/pages/admin/manage-users.blade.php ENDPATH**/ ?>