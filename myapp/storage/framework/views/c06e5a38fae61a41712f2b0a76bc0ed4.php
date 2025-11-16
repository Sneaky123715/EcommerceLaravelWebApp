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
        <h2 style="font-size: 1.5rem; text-align: center; margin-bottom: 0.5rem; color: white;">Welcome Back</h2>
        <p style="text-align: center; color: #b0b0e0; margin-bottom: 2rem; font-size: 0.95rem;">Log in to your TechHub account</p>
    </div>

    <!-- Session Status -->
    <?php if (isset($component)) { $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth-session-status','data' => ['class' => 'mb-4','status' => session('status')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth-session-status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-4','status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('status'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $attributes = $__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__attributesOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5)): ?>
<?php $component = $__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5; ?>
<?php unset($__componentOriginal7c1bf3a9346f208f66ee83b06b607fb5); ?>
<?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>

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
                autofocus 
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
                autocomplete="current-password"
                class="form-input"
            />
            <?php if($errors->has('password')): ?>
                <div class="error-text"><?php echo e($errors->first('password')); ?></div>
            <?php endif; ?>
        </div>

        <!-- Remember Me -->
        <div class="checkbox-group">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me"><?php echo e(__('Remember me')); ?></label>
        </div>

        <!-- Google reCAPTCHA -->
        <?php if(config('captcha.sitekey')): ?>
            <div class="form-group recaptcha-wrapper">
                <div class="g-recaptcha" data-sitekey="<?php echo e(config('captcha.sitekey')); ?>"></div>
            </div>
            <?php if($errors->has('g-recaptcha-response')): ?>
                <div class="error-text" style="text-align: center; margin-bottom: 1rem;">
                    <?php echo e($errors->first('g-recaptcha-response')); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Sliding Puzzle Captcha -->
        <?php if(Route::has('sliding.puzzle.generate')): ?>
            <div class="form-group">
                <?php if (isset($component)) { $__componentOriginalde2bdd7fe69d05450c376c9b6f066dbe = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde2bdd7fe69d05450c376c9b6f066dbe = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sliding-puzzle-captcha','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sliding-puzzle-captcha'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde2bdd7fe69d05450c376c9b6f066dbe)): ?>
<?php $attributes = $__attributesOriginalde2bdd7fe69d05450c376c9b6f066dbe; ?>
<?php unset($__attributesOriginalde2bdd7fe69d05450c376c9b6f066dbe); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde2bdd7fe69d05450c376c9b6f066dbe)): ?>
<?php $component = $__componentOriginalde2bdd7fe69d05450c376c9b6f066dbe; ?>
<?php unset($__componentOriginalde2bdd7fe69d05450c376c9b6f066dbe); ?>
<?php endif; ?>
                <?php if($errors->has('puzzle_verification_token')): ?>
                    <div class="error-text"><?php echo e($errors->first('puzzle_verification_token')); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn-submit"><?php echo e(__('Log In')); ?></button>

        <div class="form-divider">—— or ——</div>

        <div class="form-links">
            <?php if(Route::has('password.request')): ?>
                <a href="<?php echo e(route('password.request')); ?>"><?php echo e(__('Forgot password?')); ?></a>
                <span class="divider">•</span>
            <?php endif; ?>
            <a href="<?php echo e(route('register')); ?>"><?php echo e(__('Create account')); ?></a>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\auth\login.blade.php ENDPATH**/ ?>