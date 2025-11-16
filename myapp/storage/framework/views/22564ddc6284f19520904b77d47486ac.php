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
                <h1 class="font-script gold-accent text-5xl mb-2">TechHub</h1>
                <h2 class="section-title mb-1">Order Confirmation</h2>
                <p class="text-sm text-yellow-600 font-semibold">Thank You!</p>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-16">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            <div class="card-luxury rounded-2xl p-8 text-center mb-8 border-l-8 border-green-500">
                <div class="text-6xl mb-4">✓</div>
                <h3 class="text-3xl font-bold text-gray-900 mb-2">Order Placed Successfully!</h3>
                <p class="text-gray-600 text-lg mb-4">Your gaming gear is being prepared for shipment</p>
                <p class="text-2xl gold-accent font-bold">Order #<?php echo e($order->id); ?></p>
            </div>

            <!-- Order Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Order Info -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Order Details</h3>
                    <div class="space-y-3 text-gray-700">
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Order Date</p>
                            <p><?php echo e($order->created_at->format('M d, Y \a\t h:i A')); ?></p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Status</p>
                            <span class="inline-block px-3 py-1 bg-gradient-to-r from-blue-400 to-blue-500 text-white rounded-full text-sm font-semibold">
                                <?php echo e(ucfirst($order->status)); ?>

                            </span>
                        </div>
                        <div>
                             <p class="text-sm font-semibold text-gray-600">Total Amount</p>
                             <p class="text-2xl gold-accent font-bold">₱<?php echo e(number_format($order->total_price, 2)); ?></p>
                         </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Shipping Address</h3>
                    <div class="text-gray-700 space-y-1">
                        <p class="font-semibold"><?php echo e($order->shipping_name); ?></p>
                        <p><?php echo e($order->shipping_address); ?></p>
                        <p><?php echo e($order->shipping_city); ?></p>
                        <p><?php echo e($order->shipping_phone); ?></p>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="card-luxury rounded-2xl p-6 mb-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Your Items</h3>
                <div class="space-y-4">
                    <?php
                        $items = $order->items_data;
                        if (is_string($items)) {
                            $items = json_decode($items, true);
                        }
                        $items = $items ?? [];
                    ?>
                    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                         <div class="flex justify-between items-center border-b border-gray-200 pb-4 last:border-0">
                             <div>
                                 <p class="font-semibold text-gray-900"><?php echo e($item['product_name']); ?></p>
                                 <p class="text-sm text-gray-600">Quantity: <?php echo e($item['quantity']); ?></p>
                                 <p class="text-sm text-gray-600">Price per unit: ₱<?php echo e(number_format($item['price'], 2)); ?></p>
                             </div>
                             <p class="font-bold gold-accent">₱<?php echo e(number_format($item['price'] * $item['quantity'], 2)); ?></p>
                         </div>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                         <p class="text-gray-600">No items in this order.</p>
                     <?php endif; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="<?php echo e(route('shop.index')); ?>" class="px-8 py-3 border-2 border-blue-500 text-blue-600 rounded-lg font-bold hover:border-blue-600">
                    Continue Shopping
                </a>
                <a href="<?php echo e(route('orders.my')); ?>" class="px-8 py-3 border-2 border-yellow-500 text-yellow-600 rounded-lg font-bold hover:border-yellow-600">
                    View All Orders
                </a>
                <a href="<?php echo e(route('dashboard')); ?>" class="px-8 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                    Back to Dashboard
                </a>
            </div>

            <!-- Message -->
            <div class="mt-12 text-center p-8 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl border border-yellow-200">
                <p class="text-gray-700 text-lg mb-2">🎮 Your premium gaming equipment is being carefully packed and will ship shortly</p>
                <p class="text-gray-600">You'll receive tracking updates via email shortly</p>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views/checkout/confirmation.blade.php ENDPATH**/ ?>