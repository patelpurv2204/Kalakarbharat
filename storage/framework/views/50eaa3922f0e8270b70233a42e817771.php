<?php $__env->startSection('title', 'Discover Creators — KalakarBharat'); ?>
<?php $__env->startSection('page-title', 'Discover Creators'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $crafts = $creators->pluck('craft')->filter()->unique()->values();
?>
<div class="grid-3 stagger" style="margin-bottom:20px">
    <div class="card stat-card"><div class="stat-value" style="color:var(--violet)"><?php echo e($creators->count()); ?></div><div class="stat-label">Creators on Platform</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--pink)"><?php echo e($crafts->count()); ?></div><div class="stat-label">Crafts Available</div></div>
    <div class="card stat-card"><div class="stat-value" style="color:var(--lime)"><?php echo e($creators->avg('rating') ? number_format($creators->avg('rating'), 1) : '—'); ?>★</div><div class="stat-label">Avg. Creator Rating</div></div>
</div>


<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px" id="craftFilter">
    <button data-craft="all" class="craft-chip active" style="padding:7px 14px;border-radius:20px;border:1.5px solid var(--violet);background:var(--violet);color:#fff;font-size:0.8rem;font-weight:600;cursor:pointer;transition:all .2s">All</button>
    <?php $__currentLoopData = $crafts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $craft): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <button data-craft="<?php echo e($craft); ?>" class="craft-chip" style="padding:7px 14px;border-radius:20px;border:1.5px solid var(--line);background:transparent;color:var(--ink-soft);font-size:0.8rem;font-weight:600;cursor:pointer;transition:all .2s"><?php echo e(ucfirst($craft)); ?></button>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="grid-3 stagger" id="creatorGrid">
    <?php $__currentLoopData = $creators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card creator-card" data-craft="<?php echo e($c->craft ?? 'all'); ?>" style="text-align:center">
        <div style="width:72px;height:72px;border-radius:18px;overflow:hidden;margin:0 auto 12px;background:linear-gradient(135deg,<?php echo e($c->avatar_color_1); ?>,<?php echo e($c->avatar_color_2); ?>);position:relative;box-shadow:0 4px 12px rgba(0,0,0,0.1)">
            <?php if($c->avatar): ?>
                <img src="<?php echo e(asset('storage/' . $c->avatar)); ?>" alt="<?php echo e($c->name); ?>" class="profile-img" style="width:100%;height:100%;object-fit:cover;border:none;box-shadow:none">
            <?php else: ?>
                <div style="width:100%;height:100%;display:grid;place-items:center;color:#fff;font-weight:700;font-family:var(--font-display);font-size:1.3rem"><?php echo e($c->getAvatarInitial()); ?></div>
            <?php endif; ?>
            <?php if($c->isOnline()): ?>
                <span style="position:absolute;bottom:2px;right:2px;width:12px;height:12px;border-radius:50%;background:var(--success);border:2.5px solid var(--paper)"></span>
            <?php endif; ?>
            
            <div style="position:absolute;top:-4px;right:-4px;width:22px;height:22px;border-radius:50%;background:var(--paper);border:2px solid var(--paper);display:grid;place-items:center;color:var(--violet)" title="<?php echo e(ucfirst($c->craft ?? 'creator')); ?>">
                <?php
                    $craftIcons = [
                        'illustration' => '✏️', 'animation' => '🎬', 'uiux' => '🎨',
                        'writing' => '✍️', 'brand' => '🏷️', 'photo' => '📸',
                        'audio' => '🎙️', 'social' => '📱', 'video' => '🎥',
                    ];
                ?>
                <?php echo e($craftIcons[$c->craft ?? ''] ?? '👤'); ?>

            </div>
        </div>
        <h3 style="font-family:var(--font-display);font-weight:700;font-size:1.02rem;margin:0 0 2px"><?php echo e($c->name); ?></h3>
        <?php if($user->pincode && $c->hasSamePincode($user->pincode)): ?>
        <span class="badge badge-success" style="margin-bottom:4px">📍 Same pincode · <?php echo e($c->pincode); ?></span>
        <?php endif; ?>
        <p style="font-size:0.78rem;color:var(--ink-soft);margin:0 0 4px"><?php echo e(ucfirst($c->craft ?? 'Multi-craft')); ?> · <?php echo e($c->location ?? 'India'); ?></p>
        <div style="display:flex;gap:6px;justify-content:center;margin-bottom:10px;flex-wrap:wrap">
            <span class="skill-pill" style="font-size:0.7rem;padding:4px 10px">
                <span class="craft-dot" style="background:var(--violet)"></span>
                LV <?php echo e($c->level); ?>

            </span>
            <span class="skill-pill" style="font-size:0.7rem;padding:4px 10px;color:var(--amber)">
                <?php echo e(number_format($c->rating ?? 0, 1)); ?>★
            </span>
            <span class="skill-pill" style="font-size:0.7rem;padding:4px 10px;color:var(--ink-soft)">
                <?php echo e($c->kaam_count); ?> kaam
            </span>
        </div>
        <?php if($c->bio): ?>
        <p style="font-size:0.78rem;color:var(--ink-soft);margin:0 0 12px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden"><?php echo e($c->bio); ?></p>
        <?php endif; ?>
        <?php if($c->socialAccounts()): ?>
        <div style="display:flex;gap:6px;justify-content:center;flex-wrap:wrap;margin-bottom:12px">
            <?php $__currentLoopData = $c->socialAccounts(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platform => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($url); ?>" target="_blank" rel="noopener" class="skill-pill" style="font-size:0.7rem;text-decoration:none"><?php echo e(ucfirst($platform)); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
        <div style="display:flex;gap:8px;justify-content:center">
            <a href="<?php echo e(route('creators.show', $c)); ?>" class="btn btn-ghost" style="padding:8px 14px;font-size:0.8rem;text-decoration:none">View profile</a>
            <a href="<?php echo e(route('brand.post')); ?>" class="btn btn-primary" style="padding:8px 14px;font-size:0.8rem">Hire</a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<script>
document.querySelectorAll('.craft-chip').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.craft-chip').forEach(b => {
            b.style.borderColor = 'var(--line)';
            b.style.background = 'transparent';
            b.style.color = 'var(--ink-soft)';
        });
        btn.style.borderColor = 'var(--violet)';
        btn.style.background = 'var(--violet)';
        btn.style.color = '#fff';
        const craft = btn.dataset.craft;
        document.querySelectorAll('.creator-card').forEach(card => {
            card.style.display = (craft === 'all' || card.dataset.craft === craft) ? '' : 'none';
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\startup\discover.blade.php ENDPATH**/ ?>