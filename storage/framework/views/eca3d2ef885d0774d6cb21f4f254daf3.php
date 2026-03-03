<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title', 'backRoute', 'backText' => 'Back', 'formAction', 'formMethod' => 'POST', 'submitText' => 'Save', 'cancelAction' => 'window.history.back()']));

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

foreach (array_filter((['title', 'backRoute', 'backText' => 'Back', 'formAction', 'formMethod' => 'POST', 'submitText' => 'Save', 'cancelAction' => 'window.history.back()']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-800"><?php echo e($title); ?></h1>
        <?php if($backRoute): ?>
            <a href="<?php echo e($backRoute); ?>" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                <i class="fas fa-arrow-left mr-2"></i> <?php echo e($backText); ?>

            </a>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="p-6">
            <form action="<?php echo e($formAction); ?>" method="<?php echo e($formMethod); ?>" <?php echo e($attributes); ?>>
                <?php echo csrf_field(); ?>
                <?php if($formMethod !== 'POST'): ?>
                    <?php echo method_field($formMethod); ?>
                <?php endif; ?>
                
                <div class="space-y-6">
                    <?php echo e($slot); ?>

                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" 
                            onclick="<?php echo e($cancelAction); ?>"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-save mr-2"></i> <?php echo e($submitText); ?>

                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\wapp-AssetLab\resources\views/components/admin/form-wrapper.blade.php ENDPATH**/ ?>