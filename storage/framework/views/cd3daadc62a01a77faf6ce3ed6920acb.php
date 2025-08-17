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
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <?php echo e(__('Earnings')); ?>

            </h2>
            <a href="<?php echo e(route('vendor.dashboard')); ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded">
                <?php echo e(__('Back to Dashboard')); ?>

            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
                    <div class="text-sm text-gray-500"><?php echo e(__('Total Earnings')); ?></div>
                    <div class="text-2xl font-semibold">₱<?php echo e(number_format($summary['total_earnings'] ?? 0, 2)); ?></div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
                    <div class="text-sm text-gray-500"><?php echo e(__('Pending')); ?></div>
                    <div class="text-2xl font-semibold">₱<?php echo e(number_format($summary['pending_earnings'] ?? 0, 2)); ?></div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
                    <div class="text-sm text-gray-500"><?php echo e(__('Paid Out')); ?></div>
                    <div class="text-2xl font-semibold">₱<?php echo e(number_format($summary['paid_earnings'] ?? 0, 2)); ?></div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
                    <div class="text-sm text-gray-500"><?php echo e(__('This Month')); ?></div>
                    <div class="text-2xl font-semibold">₱<?php echo e(number_format($summary['this_month_earnings'] ?? 0, 2)); ?></div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <form method="GET" action="<?php echo e(route('vendor.earnings.index')); ?>" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div>
                            <label class="block text-sm text-gray-700"><?php echo e(__('Status')); ?></label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">-- <?php echo e(__('All')); ?> --</option>
                                <option value="pending" <?php if(request('status')==='pending'): echo 'selected'; endif; ?>><?php echo e(__('Pending')); ?></option>
                                <option value="paid_out" <?php if(request('status')==='paid_out'): echo 'selected'; endif; ?>><?php echo e(__('Paid out')); ?></option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700"><?php echo e(__('Date from')); ?></label>
                            <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700"><?php echo e(__('Date to')); ?></label>
                            <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        </div>
                        <div class="flex items-end gap-2">
                            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded" type="submit"><?php echo e(__('Filter')); ?></button>
                            <a href="<?php echo e(route('vendor.earnings.index')); ?>" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded"><?php echo e(__('Reset')); ?></a>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Date')); ?></th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Order')); ?></th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Product')); ?></th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Gross')); ?></th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Commission')); ?></th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Net')); ?></th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('Status')); ?></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php $__empty_1 = true; $__currentLoopData = $earnings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $earning): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700"><?php echo e($earning->earned_at?->format('Y-m-d')); ?></td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-blue-700">
                                            <?php if($earning->order): ?>
                                                <?php echo e($earning->order->order_number ?? ('#' . $earning->order->id)); ?>

                                            <?php else: ?>
                                                —
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">
                                            <?php echo e($earning->product?->name ?? '—'); ?>

                                        </td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-right text-gray-700">₱<?php echo e(number_format($earning->gross_amount, 2)); ?></td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-right text-gray-700">₱<?php echo e(number_format($earning->commission_amount, 2)); ?> (<?php echo e($earning->commission_rate * 100); ?>%)</td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm text-right font-medium">₱<?php echo e(number_format($earning->net_amount, 2)); ?></td>
                                        <td class="px-4 py-2 whitespace-nowrap text-sm">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                <?php if($earning->status === 'paid_out'): ?> bg-green-100 text-green-800
                                                <?php elseif($earning->status === 'pending'): ?> bg-yellow-100 text-yellow-800
                                                <?php else: ?> bg-gray-100 text-gray-800
                                                <?php endif; ?>">
                                                <?php echo e(str_replace('_', ' ', ucfirst($earning->status))); ?>

                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center text-gray-500"><?php echo e(__('No earnings found.')); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <?php echo e($earnings->withQueryString()->links()); ?>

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

<?php /**PATH D:\xampp\htdocs\ecommerce site php\resources\views/vendor/earnings/index.blade.php ENDPATH**/ ?>