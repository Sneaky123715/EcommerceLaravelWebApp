<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div>
        <h2 style="font-size: 1.5rem; text-align: center; margin-bottom: 0.5rem; color: white;">Create Account</h2>
        <p style="text-align: center; color: #b0b0e0; margin-bottom: 2rem; font-size: 0.95rem;">Join TechHub for premium tech shopping</p>
    </div>

    <form method="POST" action="<?php echo e(route('register')); ?>">
        <?php echo csrf_field(); ?>

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="form-label"><?php echo e(__('Full Name')); ?></label>
            <input 
                id="name" 
                type="text" 
                name="name" 
                value="<?php echo e(old('name')); ?>" 
                placeholder="John Doe" 
                required 
                autofocus 
                autocomplete="name"
                class="form-input"
            />
            <?php if($errors->has('name')): ?>
                <div class="error-text"><?php echo e($errors->first('name')); ?></div>
            <?php endif; ?>
        </div>

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label"><?php echo e(__('Email Address')); ?></label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="<?php echo e(old('email')); ?>" 
                placeholder="your@email.com" 
                required 
                autocomplete="username"
                class="form-input"
            />
            <?php if($errors->has('email')): ?>
                <div class="error-text"><?php echo e($errors->first('email')); ?></div>
            <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label"><?php echo e(__('Password')); ?></label>
            <input 
                id="password" 
                type="password" 
                name="password" 
                placeholder="••••••••" 
                required 
                autocomplete="new-password"
                class="form-input"
            />
            <?php if($errors->has('password')): ?>
                <div class="error-text"><?php echo e($errors->first('password')); ?></div>
            <?php endif; ?>
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label"><?php echo e(__('Confirm Password')); ?></label>
            <input 
                id="password_confirmation" 
                type="password" 
                name="password_confirmation" 
                placeholder="••••••••" 
                required 
                autocomplete="new-password"
                class="form-input"
            />
            <?php if($errors->has('password_confirmation')): ?>
                <div class="error-text"><?php echo e($errors->first('password_confirmation')); ?></div>
            <?php endif; ?>
        </div>

        <!-- reCAPTCHA -->
        <?php if(config('captcha.sitekey')): ?>
            <div class="form-group recaptcha-wrapper">
                <?php echo app('captcha')->renderJs(); ?>

                <?php echo app('captcha')->display(); ?>

            </div>
            <?php if($errors->has('g-recaptcha-response')): ?>
                <div class="error-text" style="text-align: center; margin-bottom: 1rem;">
                    <?php echo e($errors->first('g-recaptcha-response')); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>

        <button type="submit" class="btn-submit"><?php echo e(__('Create Account')); ?></button>

        <div class="form-divider">—— or ——</div>

        <div class="form-links">
            <span style="color: #b0b0e0;">Already have an account?</span>
            <a href="<?php echo e(route('login')); ?>"><?php echo e(__('Log in')); ?></a>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\auth\register.blade.php ENDPATH**/ ?>