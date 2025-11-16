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
                <h2 class="section-title mb-1">Culinary Excellence</h2>
                <p class="text-sm text-yellow-600 font-semibold tracking-wider">✨ Tasteful or Tender - Premium Meal Kits ✨</p>
            </div>
            <a href="<?php echo e(route('meal-kits.create')); ?>" class="animated-btn">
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
                    <?php echo e(__('+ Create New Meal')); ?>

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
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <?php if(session('success')): ?>
                <div class="mb-8 p-4 bg-gradient-to-r from-green-400 to-emerald-400 text-white rounded-lg shadow-lg border border-green-300 backdrop-blur">
                    <span class="font-semibold">✓ <?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <div class="mb-8">
                <p class="text-center text-gray-600 text-sm uppercase tracking-widest font-semibold">Our Premium Selection</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                <?php $__empty_1 = true; $__currentLoopData = $mealKits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="card-luxury rounded-2xl overflow-hidden group">
                        <div class="meal-image h-40 overflow-hidden relative bg-gradient-to-br from-gray-200 to-gray-300">
                            <?php if($kit->image_url): ?>
                                <img src="<?php echo e($kit->image_url); ?>" alt="<?php echo e($kit->name); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-r from-yellow-300 to-yellow-500 flex items-center justify-center">
                                    <span class="text-white font-semibold">Premium Cuisine</span>
                                </div>
                            <?php endif; ?>
                            <?php if($kit->stock <= 5): ?>
                                <div class="absolute top-2 right-2 premium-badge px-3 py-1 rounded-full text-xs">LIMITED</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="p-6">
                            <h3 class="font-bold text-lg text-gray-900 mb-2 group-hover:text-yellow-600 transition-colors"><?php echo e($kit->name); ?></h3>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed"><?php echo e($kit->description); ?></p>
                            
                            <div class="mb-4">
                                <div class="flex justify-between items-baseline mb-2">
                                    <span class="premium-price">$<?php echo e(number_format($kit->price, 2)); ?></span>
                                    <span class="cuisine-badge px-3 py-1 rounded-full text-xs"><?php echo e($kit->cuisine_type ?? 'Fusion'); ?></span>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center text-xs text-gray-600 mb-4 p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-semibold text-gray-800">🍽️</p>
                                    <p><?php echo e($kit->servings); ?></p>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">⏱️</p>
                                    <p><?php echo e($kit->prep_time); ?>m</p>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">📦</p>
                                    <p class="<?php echo e($kit->stock > 0 ? 'text-green-600' : 'text-red-600'); ?> font-bold"><?php echo e($kit->stock); ?></p>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <a href="<?php echo e(route('meal-kits.show', $kit->id)); ?>" class="flex-1 text-center px-3 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg text-sm font-semibold hover:shadow-lg transition-all hover:-translate-y-0.5">View</a>
                                <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="flex-1">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="type" value="meal_kit">
                                    <input type="hidden" name="id" value="<?php echo e($kit->id); ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full px-3 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg text-sm font-semibold hover:shadow-lg transition-all hover:-translate-y-0.5">🛒 Add</button>
                                </form>
                                <a href="<?php echo e(route('meal-kits.edit', $kit->id)); ?>" class="flex-1 text-center px-3 py-2 bg-gradient-to-r from-amber-500 to-amber-600 text-white rounded-lg text-sm font-semibold hover:shadow-lg transition-all hover:-translate-y-0.5">Edit</a>
                                <form action="<?php echo e(route('meal-kits.destroy', $kit->id)); ?>" method="POST" class="flex-1" onsubmit="return confirm('Remove this culinary masterpiece?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="w-full px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg text-sm font-semibold hover:shadow-lg transition-all hover:-translate-y-0.5">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full text-center py-20">
                        <div class="text-6xl mb-4">🍽️</div>
                        <p class="text-gray-700 text-lg font-semibold">No culinary creations yet. Let's build your menu!</p>
                        <a href="<?php echo e(route('meal-kits.create')); ?>" class="inline-block mt-6 px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                            Create Your First Masterpiece
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-12">
                <?php echo e($mealKits->links()); ?>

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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\meal-kits\index.blade.php ENDPATH**/ ?>