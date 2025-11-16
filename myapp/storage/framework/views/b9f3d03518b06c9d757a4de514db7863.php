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
                <h2 class="section-title mb-1"><?php echo e($product->name); ?></h2>
                <p class="text-sm text-yellow-600 font-semibold"><?php echo e($product->cuisine_type ?? 'Premium Meal'); ?></p>
            </div>
            <div class="flex gap-4 items-center">
                <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 font-semibold">✏️ Edit</a>
                <a href="<?php echo e(route('shop.index')); ?>" class="text-yellow-600 hover:text-yellow-700 font-semibold">← Back to Shop</a>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-16">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="card-luxury rounded-2xl overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                    <!-- Image -->
                    <div>
                        <div class="meal-image h-96 overflow-hidden rounded-xl relative bg-gradient-to-br from-gray-200 to-gray-300">
                            <?php if($product->image_url): ?>
                                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-r from-yellow-300 to-yellow-500 flex items-center justify-center">
                                    <span class="text-white font-semibold text-2xl">🍽️</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Details -->
                    <div>
                        <div class="mb-6">
                            <p class="text-sm text-gray-600 uppercase tracking-widest font-semibold mb-2">Premium Meal</p>
                            <h1 class="text-4xl font-bold text-gray-900 mb-2"><?php echo e($product->name); ?></h1>
                            <p class="text-gray-600 leading-relaxed"><?php echo e($product->description); ?></p>
                        </div>

                        <!-- Price & Stock -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="card-luxury p-4 rounded-xl">
                                <p class="text-gray-600 text-sm font-semibold mb-1">Price</p>
                                <p class="premium-price">$<?php echo e(number_format($product->price, 2)); ?></p>
                            </div>
                            <div class="card-luxury p-4 rounded-xl">
                                <p class="text-gray-600 text-sm font-semibold mb-1">In Stock</p>
                                <p class="text-2xl font-bold <?php echo e($product->stock > 0 ? 'text-green-600' : 'text-red-600'); ?>"><?php echo e($product->stock); ?></p>
                            </div>
                        </div>

                        <!-- Meal Details -->
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="card-luxury p-4 rounded-xl text-center">
                                <p class="text-2xl mb-1">🍽️</p>
                                <p class="text-xs text-gray-600">Servings</p>
                                <p class="font-bold text-lg"><?php echo e($product->servings ?? 2); ?></p>
                            </div>
                            <div class="card-luxury p-4 rounded-xl text-center">
                                <p class="text-2xl mb-1">⏱️</p>
                                <p class="text-xs text-gray-600">Prep Time</p>
                                <p class="font-bold text-lg"><?php echo e($product->prep_time ?? 30); ?>m</p>
                            </div>
                            <div class="card-luxury p-4 rounded-xl text-center">
                                <p class="text-2xl mb-1">🍴</p>
                                <p class="text-xs text-gray-600">Cuisine</p>
                                <p class="font-bold text-sm"><?php echo e($product->cuisine_type ?? 'Premium'); ?></p>
                            </div>
                        </div>

                        <!-- Ingredients -->
                        <?php if($product->ingredients): ?>
                            <div class="mb-6">
                                <h3 class="font-bold text-lg text-gray-900 mb-3">Ingredients</h3>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <ul class="space-y-2">
                                        <?php $__currentLoopData = json_decode($product->ingredients); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="text-sm text-gray-700 flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span>
                                                <?php echo e($ingredient); ?>

                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Instructions -->
                        <?php if($product->instructions): ?>
                            <div class="mb-6">
                                <h3 class="font-bold text-lg text-gray-900 mb-3">Preparation</h3>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <ol class="space-y-2">
                                        <?php $__currentLoopData = json_decode($product->instructions); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $instruction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="text-sm text-gray-700 flex gap-3">
                                                <span class="font-bold text-yellow-600 w-6"><?php echo e($index + 1); ?>.</span>
                                                <span><?php echo e($instruction); ?></span>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ol>
                                </div>
                            </div>
                        <?php endif; ?>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\products\show.blade.php ENDPATH**/ ?>