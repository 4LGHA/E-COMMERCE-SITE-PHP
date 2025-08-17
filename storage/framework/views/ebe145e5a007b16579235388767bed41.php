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
                <?php echo e(__('Create Product')); ?>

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
                            <div class="flex">
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800"><?php echo e(__('There were problems with your submission:')); ?></h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <ul class="list-disc pl-5 space-y-1">
                                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><?php echo e($error); ?></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('vendor.products.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
                        <?php echo csrf_field(); ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Category -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700"><?php echo e(__('Category')); ?></label>
                                <select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">-- <?php echo e(__('Select a category')); ?> --</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>" <?php if(old('category_id') == $category->id): echo 'selected'; endif; ?>>
                                            <?php echo e($category->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700"><?php echo e(__('Product Name')); ?></label>
                                <input type="text" name="name" id="name" value="<?php echo e(old('name')); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700"><?php echo e(__('Price')); ?></label>
                                <input type="number" name="price" id="price" step="0.01" min="0" value="<?php echo e(old('price')); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <!-- Compare at price -->
                            <div>
                                <label for="compare_price" class="block text-sm font-medium text-gray-700"><?php echo e(__('Compare at Price (optional)')); ?></label>
                                <input type="number" name="compare_price" id="compare_price" step="0.01" min="0" value="<?php echo e(old('compare_price')); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- SKU -->
                            <div>
                                <label for="sku" class="block text-sm font-medium text-gray-700"><?php echo e(__('SKU (optional)')); ?></label>
                                <input type="text" name="sku" id="sku" value="<?php echo e(old('sku')); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="PRD-XXXXXXXX">
                            </div>

                            <!-- Stock quantity -->
                            <div>
                                <label for="stock_quantity" class="block text-sm font-medium text-gray-700"><?php echo e(__('Stock Quantity')); ?></label>
                                <input type="number" name="stock_quantity" id="stock_quantity" min="0" value="<?php echo e(old('stock_quantity', 0)); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <!-- Track inventory -->
                            <div class="md:col-span-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="track_inventory" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" <?php if(old('track_inventory', true)): echo 'checked'; endif; ?>>
                                    <span class="ml-2 text-sm text-gray-700"><?php echo e(__('Track inventory for this product')); ?></span>
                                </label>
                            </div>

                            <!-- Weight -->
                            <div>
                                <label for="weight" class="block text-sm font-medium text-gray-700"><?php echo e(__('Weight (kg) (optional)')); ?></label>
                                <input type="number" name="weight" id="weight" step="0.01" min="0" value="<?php echo e(old('weight')); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- Dimensions -->
                            <div>
                                <label for="dimensions" class="block text-sm font-medium text-gray-700"><?php echo e(__('Dimensions (optional)')); ?></label>
                                <input type="text" name="dimensions" id="dimensions" value="<?php echo e(old('dimensions')); ?>" placeholder="L x W x H" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- Featured -->
                            <div class="md:col-span-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="is_featured" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" <?php if(old('is_featured', false)): echo 'checked'; endif; ?>>
                                    <span class="ml-2 text-sm text-gray-700"><?php echo e(__('Mark as featured')); ?></span>
                                </label>
                            </div>
                        </div>

                        <!-- Short Description -->
                        <div>
                            <label for="short_description" class="block text-sm font-medium text-gray-700"><?php echo e(__('Short Description (optional)')); ?></label>
                            <textarea name="short_description" id="short_description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"><?php echo e(old('short_description')); ?></textarea>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700"><?php echo e(__('Description')); ?></label>
                            <textarea name="description" id="description" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required><?php echo e(old('description')); ?></textarea>
                        </div>

                        <!-- Images -->
                        <div>
                            <label for="images" class="block text-sm font-medium text-gray-700"><?php echo e(__('Images (up to 10)')); ?></label>
                            <input type="file" name="images[]" id="images" accept="image/*" multiple class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded-md cursor-pointer focus:outline-none">
                            <p class="mt-1 text-xs text-gray-500"><?php echo e(__('JPEG, JPG, PNG, GIF, or WebP up to 5MB each.')); ?></p>
                        </div>

                        <!-- Attributes (optional, simple pairs) -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-sm font-medium text-gray-700"><?php echo e(__('Attributes (optional)')); ?></label>
                                <button type="button" id="add-attr" class="text-sm text-blue-600 hover:text-blue-800">+ <?php echo e(__('Add attribute')); ?></button>
                            </div>
                            <div id="attributes-wrapper" class="space-y-2">
                                <!-- Attribute rows will be appended here by a tiny inline script -->
                            </div>
                            <template id="attr-row-template">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                    <input type="text" name="attributes[][name]" placeholder="Name (e.g. Color)" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <div class="flex gap-2">
                                        <input type="text" name="attributes[][value]" placeholder="Value (e.g. Red)" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <button type="button" class="remove-attr px-3 py-2 bg-red-50 text-red-700 rounded hover:bg-red-100"><?php echo e(__('Remove')); ?></button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="<?php echo e(route('vendor.products.index')); ?>" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded"><?php echo e(__('Cancel')); ?></a>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded"><?php echo e(__('Create Product')); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const addBtn = document.getElementById('add-attr');
            const wrap = document.getElementById('attributes-wrapper');
            const tpl = document.getElementById('attr-row-template');

            addBtn?.addEventListener('click', () => {
                const node = tpl.content.cloneNode(true);
                wrap.appendChild(node);
                attachRemoveHandlers();
            });

            function attachRemoveHandlers() {
                wrap.querySelectorAll('.remove-attr').forEach(btn => {
                    btn.onclick = () => btn.closest('.grid')?.remove();
                });
            }
        });
    </script>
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

<?php /**PATH D:\xampp\htdocs\ecommerce site php\resources\views/vendor/products/create.blade.php ENDPATH**/ ?>