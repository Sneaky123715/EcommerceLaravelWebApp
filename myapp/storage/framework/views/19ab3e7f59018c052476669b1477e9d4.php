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
        <div>
            <h1 class="font-script gold-accent text-5xl mb-2">GabbiToT</h1>
            <h2 class="section-title mb-1">About Us</h2>
            <p class="text-sm text-yellow-600 font-semibold">(Tasteful or Tender)</p>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-16">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mission Section -->
            <div class="card-luxury rounded-2xl p-8 mb-8">
                <h2 class="section-title mb-4">Our Mission</h2>
                <p class="text-gray-700 text-lg leading-relaxed">
                    At GabbiToT, we believe that premium culinary experiences should be accessible to everyone. Our mission is to deliver chef-curated meal kits that transform home cooking into an exceptional journey of flavors, quality, and convenience. We partner with local suppliers to ensure every ingredient meets our highest standards.
                </p>
            </div>

            <!-- Values Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="card-luxury rounded-2xl p-6">
                    <div class="text-4xl mb-4">🌱</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Sustainability</h3>
                    <p class="text-gray-600">We're committed to environmentally responsible sourcing and packaging to protect our planet for future generations.</p>
                </div>
                <div class="card-luxury rounded-2xl p-6">
                    <div class="text-4xl mb-4">👨‍🍳</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Quality</h3>
                    <p class="text-gray-600">Every meal is designed by experienced chefs using only the finest, freshest ingredients available.</p>
                </div>
                <div class="card-luxury rounded-2xl p-6">
                    <div class="text-4xl mb-4">🤝</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Community</h3>
                    <p class="text-gray-600">We support local farmers and artisans, building a stronger community one meal at a time.</p>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\pages\about-us.blade.php ENDPATH**/ ?>