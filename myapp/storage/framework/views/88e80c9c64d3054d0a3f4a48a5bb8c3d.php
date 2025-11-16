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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Admin Dashboard')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Total Orders</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo e($totalOrders); ?></p>
                        </div>
                        <div class="text-4xl text-blue-500">📦</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Products</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo e($totalProducts); ?></p>
                        </div>
                        <div class="text-4xl text-green-500">🍽️</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Customers</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2"><?php echo e($totalCustomers); ?></p>
                        </div>
                        <div class="text-4xl text-purple-500">👥</div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-semibold">Revenue</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">$<?php echo e(number_format($totalRevenue, 2)); ?></p>
                        </div>
                        <div class="text-4xl text-yellow-500">💰</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <a href="<?php echo e(route('admin.products.create')); ?>" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Add Product</h3>
                    <p class="text-gray-600 text-sm">Create a new meal product</p>
                </a>

                <a href="<?php echo e(route('admin.products.index')); ?>" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Manage Products</h3>
                    <p class="text-gray-600 text-sm">View and edit all products</p>
                </a>

                <a href="<?php echo e(route('admin.orders.index')); ?>" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">View Orders</h3>
                    <p class="text-gray-600 text-sm">Manage customer orders</p>
                </a>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Recent Orders</h3>
                    
                    <?php if($recentOrders->count()): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-100 border-b">
                                    <tr>
                                        <th class="text-left px-4 py-2">Order ID</th>
                                        <th class="text-left px-4 py-2">Customer</th>
                                        <th class="text-left px-4 py-2">Total</th>
                                        <th class="text-left px-4 py-2">Status</th>
                                        <th class="text-left px-4 py-2">Date</th>
                                        <th class="text-left px-4 py-2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="px-4 py-3 font-semibold">#<?php echo e($order->id); ?></td>
                                            <td class="px-4 py-3"><?php echo e($order->user->name); ?></td>
                                            <td class="px-4 py-3 font-semibold">$<?php echo e(number_format($order->total_price, 2)); ?></td>
                                            <td class="px-4 py-3">
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                    <?php echo e($order->status === 'completed' ? 'bg-green-100 text-green-800' : ''); ?>

                                                    <?php echo e($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ''); ?>

                                                    <?php echo e($order->status === 'processing' ? 'bg-blue-100 text-blue-800' : ''); ?>

                                                    <?php echo e($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : ''); ?>

                                                ">
                                                    <?php echo e(ucfirst($order->status)); ?>

                                                </span>
                                            </td>
                                            <td class="px-4 py-3"><?php echo e($order->created_at->format('M d, Y')); ?></td>
                                            <td class="px-4 py-3">
                                                <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="text-blue-600 hover:text-blue-900 font-semibold">View</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-600 text-center py-8">No orders yet</p>
                    <?php endif; ?>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\admin\dashboard.blade.php ENDPATH**/ ?>