<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['campaign']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['campaign']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $state = $campaign->deadlineState();
    $colors = [
        'overdue' => ['#ef4444', 'rgba(239,68,68,0.1)'],
        'due-soon' => ['#d97706', 'rgba(245,158,11,0.12)'],
        'on-track' => ['#16a34a', 'rgba(34,197,94,0.1)'],
        'closed' => ['#6b7280', 'rgba(107,114,128,0.1)'],
        'none' => ['#6b7280', 'rgba(107,114,128,0.1)'],
    ];
    [$color, $bg] = $colors[$state] ?? $colors['none'];
?>

<?php if($campaign->deadline): ?>
    <span title="Project deadline: <?php echo e($campaign->deadline->format('M d, Y')); ?>"
          style="display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:8px;font-size:0.72rem;font-weight:700;color:<?php echo e($color); ?>;background:<?php echo e($bg); ?>;white-space:nowrap">
        🗓 <?php echo e($campaign->deadlineLabel()); ?>

    </span>
<?php endif; ?>
<?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views/components/deadline-badge.blade.php ENDPATH**/ ?>