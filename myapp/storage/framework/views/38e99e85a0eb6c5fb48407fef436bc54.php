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
                <h2 class="section-title mb-1">My Orders</h2>
                <p class="text-sm text-yellow-600 font-semibold">Order History</p>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-16">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <?php if($orders->isEmpty()): ?>
                <div class="text-center py-16 card-luxury rounded-2xl">
                    <div class="text-6xl mb-4">📭</div>
                    <p class="text-gray-700 text-lg font-semibold mb-6">No orders yet</p>
                    <a href="<?php echo e(route('shop.index')); ?>" class="inline-block px-8 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                        Start Shopping
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-6">
                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="card-luxury rounded-2xl p-6 hover:shadow-lg transition-all">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <!-- Order Number & Date -->
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Order Number</p>
                                    <p class="text-lg font-bold text-gray-900">#<?php echo e($order->id); ?></p>
                                    <p class="text-xs text-gray-500 mt-2"><?php echo e($order->created_at->format('M d, Y')); ?></p>
                                </div>

                                <!-- Status -->
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Status</p>
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                                        <?php echo e($order->status === 'completed' ? 'bg-gradient-to-r from-green-400 to-emerald-400 text-white' : 
                                           ($order->status === 'pending' ? 'bg-gradient-to-r from-blue-400 to-blue-500 text-white' : 'bg-gradient-to-r from-gray-400 to-gray-500 text-white')); ?>">
                                        <?php echo e(ucfirst($order->status)); ?>

                                    </span>
                                </div>

                                <!-- Items Count -->
                                <div>
                                    <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Items</p>
                                    <p class="text-lg font-bold text-gray-900"><?php echo e($order->products->count()); ?></p>
                                </div>

                                <!-- Total & Action -->
                                <div class="flex flex-col justify-between">
                                    <div>
                                        <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Total</p>
                                        <p class="text-lg gold-accent font-bold">$<?php echo e(number_format($order->total_price, 2)); ?></p>
                                    </div>
                                    <a href="<?php echo e(route('orders.show', $order->id)); ?>" class="text-center px-4 py-2 bg-yellow-500 text-white rounded-lg text-sm font-semibold hover:bg-yellow-600">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\checkout\orders.blade.php ENDPATH**/ ?>