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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Subscription Management')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <?php if($subscriptionData): ?>
                <!-- Active Subscription -->
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Current Subscription</h3>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                <?php if($subscriptionData['local']->isActive()): ?> bg-green-100 text-green-800
                                <?php elseif($subscriptionData['local']->status === 'past_due'): ?> bg-red-100 text-red-800
                                <?php elseif($subscriptionData['local']->status === 'canceled'): ?> bg-gray-100 text-gray-800
                                <?php else: ?> bg-yellow-100 text-yellow-800
                                <?php endif; ?>">
                                <?php echo e(ucfirst(str_replace('_', ' ', $subscriptionData['local']->status))); ?>

                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <dl class="space-y-3">
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Plan</dt>
                                        <dd class="text-sm text-gray-900"><?php echo e($subscriptionData['local']->plan_name); ?></dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Price</dt>
                                        <dd class="text-sm text-gray-900">₱<?php echo e(number_format($subscriptionData['local']->plan_price, 2)); ?>/month</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Current Period</dt>
                                        <dd class="text-sm text-gray-900">
                                            <?php echo e($subscriptionData['local']->current_period_start->format('M j, Y')); ?> - 
                                            <?php echo e($subscriptionData['local']->current_period_end->format('M j, Y')); ?>

                                        </dd>
                                    </div>
                                </dl>
                            </div>
                            <div>
                                <dl class="space-y-3">
                                    <?php if($subscriptionData['local']->trial_ends_at): ?>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Trial Ends</dt>
                                            <dd class="text-sm text-gray-900"><?php echo e($subscriptionData['local']->trial_ends_at->format('M j, Y')); ?></dd>
                                        </div>
                                    <?php endif; ?>
                                    <?php if($subscriptionData['local']->canceled_at): ?>
                                        <div>
                                            <dt class="text-sm font-medium text-gray-500">Cancellation Date</dt>
                                            <dd class="text-sm text-gray-900"><?php echo e($subscriptionData['local']->canceled_at->format('M j, Y')); ?></dd>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Next Billing</dt>
                                        <dd class="text-sm text-gray-900">
                                            <?php if($subscriptionData['local']->canceled_at): ?>
                                                Subscription will end on <?php echo e($subscriptionData['local']->current_period_end->format('M j, Y')); ?>

                                            <?php else: ?>
                                                <?php echo e($subscriptionData['local']->current_period_end->format('M j, Y')); ?>

                                            <?php endif; ?>
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-6 flex flex-wrap gap-3">
                            <?php if($subscriptionData['local']->isActive() && !$subscriptionData['local']->canceled_at): ?>
                                <button type="button" onclick="cancelSubscription()" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Cancel Subscription
                                </button>
                            <?php elseif($subscriptionData['local']->canceled_at && $subscriptionData['local']->current_period_end->isFuture()): ?>
                                <form action="<?php echo e(route('vendor.subscription.reactivate')); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                        Reactivate Subscription
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <button type="button" onclick="updatePaymentMethod()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Payment Method
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Billing History -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Billing History</h3>
                        <div class="text-sm text-gray-500">
                            <p>Your billing history and invoices can be viewed in your Stripe customer portal.</p>
                            <a href="#" onclick="openCustomerPortal()" class="text-blue-600 hover:text-blue-500 mt-2 inline-block">
                                View Billing History →
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- No Subscription -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-4 py-5 sm:p-6 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No Active Subscription</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Subscribe to start selling on our platform and access all vendor features.
                        </p>
                        <div class="mt-6">
                            <a href="<?php echo e(route('vendor.subscription.create')); ?>" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Subscribe Now
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Cancel Subscription Modal -->
    <div id="cancelModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg font-medium text-gray-900">Cancel Subscription</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Are you sure you want to cancel your subscription? You can choose to cancel immediately or at the end of your billing period.
                    </p>
                </div>
                <div class="items-center px-4 py-3">
                    <form id="cancelForm" action="<?php echo e(route('vendor.subscription.cancel')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="immediately" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-600">Cancel immediately (lose access now)</span>
                            </label>
                        </div>
                        <div class="flex space-x-3">
                            <button type="button" onclick="closeCancelModal()" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600">
                                Keep Subscription
                            </button>
                            <button type="submit" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-600">
                                Cancel Subscription
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cancelSubscription() {
            document.getElementById('cancelModal').classList.remove('hidden');
        }

        function closeCancelModal() {
            document.getElementById('cancelModal').classList.add('hidden');
        }

        function updatePaymentMethod() {
            // This would integrate with Stripe Elements to update payment method
            alert('Payment method update functionality would be implemented here with Stripe Elements.');
        }

        function openCustomerPortal() {
            // This would redirect to Stripe Customer Portal
            alert('Customer portal integration would be implemented here.');
        }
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
<?php /**PATH D:\xampp\htdocs\ecommerce site php\resources\views/vendor/subscription/index.blade.php ENDPATH**/ ?>