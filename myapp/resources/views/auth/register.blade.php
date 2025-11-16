<x-guest-layout>
    <div>
        <h2 style="font-size: 1.5rem; text-align: center; margin-bottom: 0.5rem; color: white;">Create Account</h2>
        <p style="text-align: center; color: #b0b0e0; margin-bottom: 2rem; font-size: 0.95rem;">Join TechHub for premium tech shopping</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label for="name" class="form-label">{{ __('Full Name') }}</label>
            <input 
                id="name" 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                placeholder="John Doe" 
                required 
                autofocus 
                autocomplete="name"
                class="form-input"
            />
            @if ($errors->has('name'))
                <div class="error-text">{{ $errors->first('name') }}</div>
            @endif
        </div>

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
                autocomplete="new-password"
                class="form-input"
            />
            @if ($errors->has('password'))
                <div class="error-text">{{ $errors->first('password') }}</div>
            @endif
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
            <input 
                id="password_confirmation" 
                type="password" 
                name="password_confirmation" 
                placeholder="••••••••" 
                required 
                autocomplete="new-password"
                class="form-input"
            />
            @if ($errors->has('password_confirmation'))
                <div class="error-text">{{ $errors->first('password_confirmation') }}</div>
            @endif
        </div>

        <!-- reCAPTCHA -->
        @if(config('captcha.sitekey'))
            <div class="form-group recaptcha-wrapper">
                {!! app('captcha')->renderJs() !!}
                {!! app('captcha')->display() !!}
            </div>
            @if ($errors->has('g-recaptcha-response'))
                <div class="error-text" style="text-align: center; margin-bottom: 1rem;">
                    {{ $errors->first('g-recaptcha-response') }}
                </div>
            @endif
        @endif

        <button type="submit" class="btn-submit">{{ __('Create Account') }}</button>

        <div class="form-divider">—— or ——</div>

        <div class="form-links">
            <span style="color: #b0b0e0;">Already have an account?</span>
            <a href="{{ route('login') }}">{{ __('Log in') }}</a>
        </div>
    </form>
</x-guest-layout>
