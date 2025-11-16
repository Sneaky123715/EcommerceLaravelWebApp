<x-guest-layout>
    <div>
        <h2 style="font-size: 1.5rem; text-align: center; margin-bottom: 0.5rem; color: white;">Welcome Back</h2>
        <p style="text-align: center; color: #b0b0e0; margin-bottom: 2rem; font-size: 0.95rem;">Log in to your TechHub account</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">{{ __('Email Address') }}</label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                placeholder="your@email.com" 
                required 
                autofocus 
                autocomplete="username"
                class="form-input"
            />
            @if ($errors->has('email'))
                <div class="error-text">{{ $errors->first('email') }}</div>
            @endif
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input 
                id="password" 
                type="password" 
                name="password" 
                placeholder="••••••••" 
                required 
                autocomplete="current-password"
                class="form-input"
            />
            @if ($errors->has('password'))
                <div class="error-text">{{ $errors->first('password') }}</div>
            @endif
        </div>

        <!-- Remember Me -->
        <div class="checkbox-group">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me">{{ __('Remember me') }}</label>
        </div>

        <!-- Google reCAPTCHA -->
        @if(config('captcha.sitekey'))
            <div class="form-group recaptcha-wrapper">
                <div class="g-recaptcha" data-sitekey="{{ config('captcha.sitekey') }}"></div>
            </div>
            @if ($errors->has('g-recaptcha-response'))
                <div class="error-text" style="text-align: center; margin-bottom: 1rem;">
                    {{ $errors->first('g-recaptcha-response') }}
                </div>
            @endif
        @endif

        <!-- Sliding Puzzle Captcha -->
        @if(Route::has('sliding.puzzle.generate'))
            <div class="form-group">
                <x-sliding-puzzle-captcha />
                @if ($errors->has('puzzle_verification_token'))
                    <div class="error-text">{{ $errors->first('puzzle_verification_token') }}</div>
                @endif
            </div>
        @endif

        <button type="submit" class="btn-submit">{{ __('Log In') }}</button>

        <div class="form-divider">—— or ——</div>

        <div class="form-links">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
                <span class="divider">•</span>
            @endif
            <a href="{{ route('register') }}">{{ __('Create account') }}</a>
        </div>
    </form>
</x-guest-layout>
