<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-script gold-accent text-5xl mb-2">GabbiToT</h1>
                <h2 class="section-title mb-1">Order Details</h2>
                <p class="text-sm text-yellow-600 font-semibold">Order #<?php echo e($order->id); ?></p>
            </div>
            <a href="<?php echo e(route('orders.my')); ?>" class="animated-btn">
                <?php if (isset($component)) { $__componentOriginald411d1792bd6cc877d687758b753742c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald411d1792bd6cc877d687758b753742c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.primary-button','data' => ['class' => 'shadow-lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('primary-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'shadow-lg']); ?>
                    ← Back to Orders
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $attributes = $__attributesOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__attributesOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald411d1792bd6cc877d687758b753742c)): ?>
<?php $component = $__componentOriginald411d1792bd6cc877d687758b753742c; ?>
<?php unset($__componentOriginald411d1792bd6cc877d687758b753742c); ?>
<?php endif; ?>
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-16">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <!-- Order Status -->
            <div class="card-luxury rounded-2xl p-8 mb-8 overflow-hidden">
                <div class="absolute inset-0 opacity-0 hover:opacity-5 bg-gradient-to-r from-yellow-500 to-orange-500 transition-opacity"></div>
                <div class="relative">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        <div>
                            <p class="text-sm text-gray-600 font-semibold uppercase mb-2">Order ID</p>
                            <p class="text-2xl font-bold gold-accent">#<?php echo e($order->id); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-semibold uppercase mb-2">Status</p>
                            <span class="inline-block px-4 py-2 rounded-full text-sm font-bold
                                <?php echo e($order->status === 'completed' ? 'bg-gradient-to-r from-green-400 to-emerald-400 text-white' : 
                                   ($order->status === 'pending' ? 'bg-gradient-to-r from-amber-400 to-yellow-400 text-white' : 
                                   ($order->status === 'shipped' ? 'bg-gradient-to-r from-blue-400 to-indigo-400 text-white' : 'bg-gradient-to-r from-red-400 to-rose-400 text-white'))); ?>">
                                <?php echo e(ucfirst($order->status)); ?>

                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-semibold uppercase mb-2">Ordered Date</p>
                            <p class="text-lg font-semibold text-gray-800"><?php echo e($order->created_at->format('M d, Y')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 font-semibold uppercase mb-2">Total Amount</p>
                            <p class="text-2xl font-bold gold-accent">$<?php echo e(number_format($order->total_amount, 2)); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Order Items -->
                <div class="lg:col-span-2">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Order Items</h3>
                    <div class="card-luxury rounded-2xl p-6 mb-8">
                        <?php if($order->items && count($order->items) > 0): ?>
                            <div class="space-y-4">
                                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center justify-between p-4 border-b border-gray-200 last:border-b-0 hover:bg-gray-50 rounded-lg transition">
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-900 mb-1"><?php echo e($item['name'] ?? 'Product'); ?></h4>
                                            <p class="text-sm text-gray-600">Qty: <?php echo e($item['quantity'] ?? 1); ?></p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-bold text-gray-900">$<?php echo e(number_format($item['price'] ?? 0, 2)); ?></p>
                                            <p class="text-sm text-gray-600"><?php echo e(number_format($item['quantity'] ?? 1)); ?> x</p>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <p class="text-gray-600 text-center py-8">No items in this order</p>
                        <?php endif; ?>
                    </div>

                    <!-- Order Timeline -->
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Order Timeline</h3>
                    <div class="card-luxury rounded-2xl p-6">
                        <div class="space-y-4">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 mt-1">
                                    <div class="h-3 w-3 rounded-full bg-gradient-to-r from-green-400 to-emerald-400 border-2 border-white"></div>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">Order Placed</p>
                                    <p class="text-sm text-gray-600"><?php echo e($order->created_at->format('M d, Y \a\t h:i A')); ?></p>
                                </div>
                            </div>
                            
                            <?php if($order->status !== 'pending'): ?>
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="h-3 w-3 rounded-full bg-gradient-to-r from-blue-400 to-indigo-400 border-2 border-white"></div>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900">Order Confirmed</p>
                                        <p class="text-sm text-gray-600"><?php echo e($order->confirmed_at ? $order->confirmed_at->format('M d, Y \a\t h:i A') : 'Processing...'); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if($order->status === 'shipped' || $order->status === 'completed'): ?>
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="h-3 w-3 rounded-full bg-gradient-to-r from-yellow-400 to-orange-400 border-2 border-white"></div>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900">Shipped</p>
                                        <p class="text-sm text-gray-600"><?php echo e($order->shipped_at ? $order->shipped_at->format('M d, Y \a\t h:i A') : 'On the way...'); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if($order->status === 'completed'): ?>
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 mt-1">
                                        <div class="h-3 w-3 rounded-full bg-gradient-to-r from-green-400 to-emerald-400 border-2 border-white"></div>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900">Delivered</p>
                                        <p class="text-sm text-gray-600"><?php echo e($order->delivered_at ? $order->delivered_at->format('M d, Y \a\t h:i A') : 'Completed'); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div>
                    <!-- Shipping Address -->
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Shipping Address</h3>
                    <div class="card-luxury rounded-2xl p-6 mb-6">
                        <div class="space-y-3">
                            <p class="text-gray-900 font-semibold"><?php echo e($order->shipping_name ?? 'Not provided'); ?></p>
                            <p class="text-sm text-gray-600"><?php echo e($order->shipping_address ?? 'No address'); ?></p>
                            <p class="text-sm text-gray-600"><?php echo e($order->shipping_city ?? ''); ?> <?php echo e($order->shipping_state ?? ''); ?> <?php echo e($order->shipping_zip ?? ''); ?></p>
                            <p class="text-sm text-gray-600"><?php echo e($order->shipping_country ?? ''); ?></p>
                            <p class="text-sm font-semibold text-gray-900 mt-3">📞 <?php echo e($order->shipping_phone ?? 'No phone'); ?></p>
                        </div>
                    </div>

                    <!-- Billing Info -->
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Billing Info</h3>
                    <div class="card-luxury rounded-2xl p-6 mb-6">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal:</span>
                                <span class="font-semibold text-gray-900">$<?php echo e(number_format($order->subtotal ?? 0, 2)); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping:</span>
                                <span class="font-semibold text-gray-900">$<?php echo e(number_format($order->shipping_cost ?? 0, 2)); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax:</span>
                                <span class="font-semibold text-gray-900">$<?php echo e(number_format($order->tax ?? 0, 2)); ?></span>
                            </div>
                            <div class="border-t border-gray-200 pt-3 flex justify-between">
                                <span class="font-bold text-gray-900">Total:</span>
                                <span class="font-bold gold-accent text-lg">$<?php echo e(number_format($order->total_amount, 2)); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Payment Method</h3>
                    <div class="card-luxury rounded-2xl p-6">
                        <div class="space-y-3">
                            <p class="text-gray-900 font-semibold flex items-center gap-2">
                                💳 <?php echo e(ucfirst($order->payment_method ?? 'Credit Card')); ?>

                            </p>
                            <p class="text-sm text-gray-600"><?php echo e($order->payment_status ?? 'Pending'); ?></p>
                            <p class="text-xs text-gray-500 mt-4">Transaction ID: <?php echo e($order->transaction_id ?? 'N/A'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\orders\show.blade.php ENDPATH**/ ?>