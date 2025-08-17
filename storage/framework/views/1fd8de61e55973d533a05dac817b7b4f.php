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
                <?php echo e(__('Edit Product')); ?>

            </h2>
            <a href="<?php echo e(route('vendor.products.index')); ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded">
                <?php echo e(__('Back to Products')); ?>

            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6 text-gray-900">

                    <?php if($errors->any()): ?>
                        <div class="mb-6 rounded-md bg-red-50 p-4 border border-red-200">
                            <h3 class="text-sm font-medium text-red-800"><?php echo e(__('There were problems with your submission:')); ?></h3>
                            <ul class="mt-2 list-disc pl-5 space-y-1 text-sm text-red-700">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('vendor.products.update', $product)); ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700"><?php echo e(__('Category')); ?></label>
                                <select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $product->category_id) == $category->id): echo 'selected'; endif; ?>>
                                            <?php echo e($category->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700"><?php echo e(__('Product Name')); ?></label>
                                <input type="text" name="name" id="name" value="<?php echo e(old('name', $product->name)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700"><?php echo e(__('Price')); ?></label>
                                <input type="number" name="price" id="price" step="0.01" min="0" value="<?php echo e(old('price', $product->price)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <div>
                                <label for="compare_price" class="block text-sm font-medium text-gray-700"><?php echo e(__('Compare at Price (optional)')); ?></label>
                                <input type="number" name="compare_price" id="compare_price" step="0.01" min="0" value="<?php echo e(old('compare_price', $product->compare_price)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="sku" class="block text-sm font-medium text-gray-700"><?php echo e(__('SKU')); ?></label>
                                <input type="text" name="sku" id="sku" value="<?php echo e(old('sku', $product->sku)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="stock_quantity" class="block text-sm font-medium text-gray-700"><?php echo e(__('Stock Quantity')); ?></label>
                                <input type="number" name="stock_quantity" id="stock_quantity" min="0" value="<?php echo e(old('stock_quantity', $product->stock_quantity)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <div class="md:col-span-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="track_inventory" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" <?php if(old('track_inventory', $product->track_inventory)): echo 'checked'; endif; ?>>
                                    <span class="ml-2 text-sm text-gray-700"><?php echo e(__('Track inventory for this product')); ?></span>
                                </label>
                            </div>

                            <div>
                                <label for="weight" class="block text-sm font-medium text-gray-700"><?php echo e(__('Weight (kg) (optional)')); ?></label>
                                <input type="number" name="weight" id="weight" step="0.01" min="0" value="<?php echo e(old('weight', $product->weight)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="dimensions" class="block text-sm font-medium text-gray-700"><?php echo e(__('Dimensions (optional)')); ?></label>
                                <input type="text" name="dimensions" id="dimensions" value="<?php echo e(old('dimensions', $product->dimensions)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="md:col-span-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" <?php if(old('is_featured', $product->is_featured)): echo 'checked'; endif; ?>>
                                    <span class="ml-2 text-sm text-gray-700"><?php echo e(__('Mark as featured')); ?></span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="short_description" class="block text-sm font-medium text-gray-700"><?php echo e(__('Short Description (optional)')); ?></label>
                            <textarea name="short_description" id="short_description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"><?php echo e(old('short_description', $product->short_description)); ?></textarea>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700"><?php echo e(__('Description')); ?></label>
                            <textarea name="description" id="description" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required><?php echo e(old('description', $product->description)); ?></textarea>
                        </div>

                        <div>
                            <label for="images" class="block text-sm font-medium text-gray-700"><?php echo e(__('Replace Images (optional)')); ?></label>
                            <input type="file" name="images[]" id="images" accept="image/*" multiple class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-md cursor-pointer focus:outline-none">
                            <p class="mt-1 text-xs text-gray-500"><?php echo e(__('Uploading new images will replace existing ones.')); ?></p>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="<?php echo e(route('vendor.products.show', $product)); ?>" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded"><?php echo e(__('Cancel')); ?></a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded"><?php echo e(__('Save Changes')); ?></button>
                        </div>
                    </form>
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

<?php /**PATH D:\xampp\htdocs\ecommerce site php\resources\views/vendor/products/edit.blade.php ENDPATH**/ ?>