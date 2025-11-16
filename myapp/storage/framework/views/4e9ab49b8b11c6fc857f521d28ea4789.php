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
                <h2 class="section-title mb-1"><?php echo e($mealKit->name); ?></h2>
                <p class="text-sm text-yellow-600 font-semibold">Premium Culinary Experience</p>
            </div>
            <a href="<?php echo e(route('meal-kits.edit', $mealKit->id)); ?>" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 font-semibold">✏️ Edit</a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Image & Details Column -->
                <div class="lg:col-span-2">
                    <div class="card-luxury rounded-2xl overflow-hidden mb-8">
                        <?php if($mealKit->image_url): ?>
                            <img src="<?php echo e($mealKit->image_url); ?>" alt="<?php echo e($mealKit->name); ?>" class="w-full h-96 object-cover rounded-2xl">
                        <?php else: ?>
                            <div class="w-full h-96 bg-gradient-to-r from-yellow-300 to-orange-400 rounded-2xl flex items-center justify-center">
                                <span class="text-white text-2xl font-semibold">🍽️ <?php echo e($mealKit->name); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Description -->
                    <?php if($mealKit->description): ?>
                        <div class="card-luxury rounded-2xl p-8 mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">About This Meal</h3>
                            <p class="text-gray-700 text-lg leading-relaxed"><?php echo e($mealKit->description); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Ingredients -->
                    <?php if($mealKit->ingredients): ?>
                        <div class="card-luxury rounded-2xl p-8 mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">🥘 Ingredients</h3>
                            <?php
                                $ingredients = is_string($mealKit->ingredients) ? json_decode($mealKit->ingredients, true) : $mealKit->ingredients;
                                if (is_string($ingredients)) {
                                    $ingredients = array_filter(array_map('trim', explode(',', $ingredients)));
                                }
                            ?>
                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="flex items-center text-gray-700">
                                        <span class="text-yellow-500 mr-3">✓</span>
                                        <?php echo e(is_array($ingredient) ? $ingredient : $ingredient); ?>

                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Instructions -->
                    <?php if($mealKit->instructions): ?>
                        <div class="card-luxury rounded-2xl p-8">
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">👨‍🍳 Cooking Instructions</h3>
                            <?php
                                $instructions = is_string($mealKit->instructions) ? json_decode($mealKit->instructions, true) : $mealKit->instructions;
                                if (is_string($instructions)) {
                                    $instructions = array_filter(array_map('trim', explode(',', $instructions)));
                                }
                            ?>
                            <ol class="space-y-3">
                                <?php $__currentLoopData = $instructions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $instruction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="flex gap-4 text-gray-700">
                                        <span class="flex-shrink-0 w-8 h-8 rounded-full bg-gradient-to-r from-yellow-500 to-orange-500 text-white flex items-center justify-center font-bold"><?php echo e($index + 1); ?></span>
                                        <span><?php echo e(is_array($instruction) ? $instruction : $instruction); ?></span>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="card-luxury rounded-2xl p-8 sticky top-20 mb-8">
                        <!-- Price -->
                        <div class="mb-6">
                            <p class="text-sm text-gray-600 font-semibold mb-1">PRICE</p>
                            <p class="premium-price text-4xl">$<?php echo e(number_format($mealKit->price, 2)); ?></p>
                        </div>

                        <!-- Cuisine -->
                        <div class="mb-6 pb-6 border-b border-gray-200">
                            <span class="cuisine-badge px-4 py-2 rounded-full"><?php echo e($mealKit->cuisine_type ?? 'Fusion'); ?></span>
                        </div>

                        <!-- Details Grid -->
                        <div class="space-y-4 mb-8 pb-8 border-b border-gray-200">
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Servings</p>
                                <p class="text-2xl font-bold text-gray-900"><?php echo e($mealKit->servings); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Prep Time</p>
                                <p class="text-2xl font-bold text-gray-900"><?php echo e($mealKit->prep_time); ?> min</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Stock Available</p>
                                <p class="text-2xl font-bold <?php echo e($mealKit->stock > 0 ? 'text-green-600' : 'text-red-600'); ?>"><?php echo e($mealKit->stock); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-600 font-semibold uppercase mb-1">Status</p>
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-bold <?php echo e($mealKit->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); ?>">
                                    <?php echo e($mealKit->is_available ? '✓ Available' : '✗ Unavailable'); ?>

                                </span>
                            </div>
                        </div>

                        <!-- Add to Cart -->
                        <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="mb-4">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="type" value="meal_kit">
                            <input type="hidden" name="id" value="<?php echo e($mealKit->id); ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-bold hover:shadow-lg transition-all mb-3">
                                🛒 Add to Cart
                            </button>
                        </form>

                        <!-- Quick Checkout -->
                        <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="mb-4" data-checkout-url="<?php echo e(route('checkout.checkout')); ?>" onsubmit="handleCheckout(event)">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="type" value="meal_kit">
                            <input type="hidden" name="id" value="<?php echo e($mealKit->id); ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                                ⚡ Buy Now
                            </button>
                        </form>
                        <script>
                            function handleCheckout(event) {
                                event.preventDefault();
                                const form = event.target;
                                const checkoutUrl = form.getAttribute('data-checkout-url');
                                form.submit();
                                setTimeout(() => {
                                    window.location.href = checkoutUrl;
                                }, 200);
                            }
                        </script>

                        <!-- Back Button -->
                        <a href="<?php echo e(route('meal-kits.index')); ?>" class="w-full block text-center px-6 py-2 border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:border-gray-500">
                            ← Back to Meals
                        </a>
                    </div>
                </div>
            </div>

                    <!-- Description -->
                    <?php if($mealKit->description): ?>
                        <div class="mt-8 pt-8 border-t">
                            <h4 class="text-lg font-bold text-gray-800 mb-3">Description</h4>
                            <p class="text-gray-700"><?php echo e($mealKit->description); ?></p>
                        </div>
                    <?php endif; ?>

                    <!-- Ingredients -->
                    <?php if($mealKit->ingredients): ?>
                        <div class="mt-6 pt-6 border-t">
                            <h4 class="text-lg font-bold text-gray-800 mb-3">Ingredients</h4>
                            <ul class="list-disc list-inside text-gray-700">
                                <?php $__currentLoopData = explode(',', $mealKit->ingredients); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e(trim($ingredient)); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Instructions -->
                    <?php if($mealKit->instructions): ?>
                        <div class="mt-6 pt-6 border-t">
                            <h4 class="text-lg font-bold text-gray-800 mb-3">Cooking Instructions</h4>
                            <p class="text-gray-700 whitespace-pre-line"><?php echo e($mealKit->instructions); ?></p>
                        </div>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\meal-kits\show.blade.php ENDPATH**/ ?>