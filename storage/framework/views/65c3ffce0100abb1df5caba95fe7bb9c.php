<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['text', 'href' => '' , 'type' => 'link', 'class']));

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

foreach (array_filter((['text', 'href' => '' , 'type' => 'link', 'class']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($type === 'link'): ?>
    <a class="<?php echo e('px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-md '. $class); ?>" href="<?php echo e($href); ?>"><?php echo e($text); ?></a>
<?php elseif($type === 'button'): ?>
    <button type="submit" class="<?php echo e('px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-md '. $class); ?>"><?php echo e($text); ?></button>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\resources\views/components/button.blade.php ENDPATH**/ ?>