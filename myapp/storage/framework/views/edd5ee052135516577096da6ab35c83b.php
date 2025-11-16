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
            <h2 class="section-title mb-1">Careers</h2>
            <p class="text-sm text-yellow-600 font-semibold">Join Our Growing Team</p>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-16">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Introduction -->
            <div class="card-luxury rounded-2xl p-8 mb-8">
                <h2 class="section-title mb-4">Build Your Career with GabbiToT</h2>
                <p class="text-gray-700 text-lg leading-relaxed">
                    We're looking for passionate individuals who share our vision of revolutionizing the meal kit industry. Whether you're a chef, engineer, designer, or business professional, there's a place for you on our team.
                </p>
            </div>

            <!-- Open Positions -->
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Open Positions</h2>
            <div class="space-y-4 mb-8">
                <div class="card-luxury rounded-2xl p-6 border-l-4 border-blue-500">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Head Chef - Menu Development</h3>
                    <p class="text-sm text-gray-600 mb-3">Full-time • Culinary</p>
                    <p class="text-gray-700">We seek an experienced chef to lead our culinary team and create innovative recipes. Requirements: 5+ years experience, passion for local sourcing.</p>
                </div>
                <div class="card-luxury rounded-2xl p-6 border-l-4 border-green-500">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Full Stack Developer</h3>
                    <p class="text-sm text-gray-600 mb-3">Full-time • Technology</p>
                    <p class="text-gray-700">Help us build the next generation of our platform. Must have experience with Laravel, React, and modern web technologies.</p>
                </div>
                <div class="card-luxury rounded-2xl p-6 border-l-4 border-purple-500">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Customer Success Manager</h3>
                    <p class="text-sm text-gray-600 mb-3">Full-time • Customer Success</p>
                    <p class="text-gray-700">Build lasting relationships with our customers and ensure their satisfaction. Excellent communication skills required.</p>
                </div>
            </div>

            <!-- Benefits -->
            <div class="card-luxury rounded-2xl p-8">
                <h2 class="section-title mb-6">Why Join GabbiToT?</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-start">
                        <div class="text-2xl mr-4">✓</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Competitive Salary</h3>
                            <p class="text-gray-600">Industry-leading compensation packages</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-2xl mr-4">✓</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Health Benefits</h3>
                            <p class="text-gray-600">Comprehensive health and wellness coverage</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-2xl mr-4">✓</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Remote Work</h3>
                            <p class="text-gray-600">Flexible work arrangements available</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="text-2xl mr-4">✓</div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-2">Professional Growth</h3>
                            <p class="text-gray-600">Continuous learning and development opportunities</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="mt-8 text-center">
                <a href="<?php echo e(route('contact')); ?>" class="inline-block px-8 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                    Apply Now →
                </a>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\pages\careers.blade.php ENDPATH**/ ?>