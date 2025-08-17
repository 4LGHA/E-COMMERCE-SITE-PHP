<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <?php echo e($product->name); ?>

            </h2>
            <a href="<?php echo e(route('vendor.products.index')); ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded">
                <?php echo e(__('Back to Products')); ?>

            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <?php if($product->main_image): ?>
                                <img src="<?php echo e($product->main_image); ?>" alt="<?php echo e($product->name); ?>" class="w-full rounded-lg object-cover">
                            <?php endif; ?>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center gap-3">
                                <h3 class="text-2xl font-bold"><?php echo e($product->name); ?></h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    <?php if($product->status === 'approved'): ?> bg-green-100 text-green-800
                                    <?php elseif($product->status === 'pending_approval'): ?> bg-yellow-100 text-yellow-800
                                    <?php elseif($product->status === 'rejected'): ?> bg-red-100 text-red-800
                                    <?php else: ?> bg-gray-100 text-gray-800
                                    <?php endif; ?>">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $product->status))); ?>

                                </span>
                            </div>
                            <p class="text-gray-600"><?php echo e($product->short_description); ?></p>
                            <p class="text-2xl font-semibold">₱<?php echo e(number_format($product->price, 2)); ?></p>
                            <?php if($product->compare_price): ?>
                                <p class="text-sm text-gray-500 line-through">₱<?php echo e(number_format($product->compare_price, 2)); ?></p>
                            <?php endif; ?>
                            <p class="text-sm text-gray-500">SKU: <?php echo e($product->sku); ?></p>
                            <p class="text-sm text-gray-500">Category: <?php echo e($product->category?->name); ?></p>
                            <p class="text-sm text-gray-500">Stock: <?php echo e($product->track_inventory ? $product->stock_quantity : 'Not tracked'); ?></p>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold mb-2"><?php echo e(__('Description')); ?></h4>
                        <div class="prose max-w-none"><?php echo nl2br(e($product->description)); ?></div>
                    </div>

                    <?php if(!empty($product->attributes)): ?>
                        <div>
                            <h4 class="text-lg font-semibold mb-2"><?php echo e(__('Attributes')); ?></h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <?php $__currentLoopData = $product->attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="rounded border p-3">
                                        <div class="text-sm text-gray-500"><?php echo e($attr['name']); ?></div>
                                        <div class="font-medium"><?php echo e($attr['value']); ?></div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="flex items-center justify-end gap-3">
                        <?php if(in_array($product->status, ['draft', 'rejected'])): ?>
                            <form action="<?php echo e(route('vendor.products.submit', $product)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded"><?php echo e(__('Submit for Approval')); ?></button>
                            </form>
                        <?php endif; ?>
                        <?php if($product->status !== 'approved'): ?>
                            <a href="<?php echo e(route('vendor.products.edit', $product)); ?>" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded"><?php echo e(__('Edit')); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>

<?php /**PATH D:\xampp\htdocs\ecommerce site php\resources\views/vendor/products/show.blade.php ENDPATH**/ ?>