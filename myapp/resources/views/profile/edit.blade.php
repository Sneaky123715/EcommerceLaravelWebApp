<x-app-layout>
    <style>
        :root {
            --primary: #00d9ff;
            --secondary: #ff006e;
            --accent: #8000ff;
            --dark: #0a0e27;
            --darker: #050811;
            --card-bg: rgba(15, 23, 42, 0.6);
        }

        .profile-container {
            background: linear-gradient(135deg, #0a0e27 0%, #050811 50%, #1a0033 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .profile-header {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.2), rgba(128, 0, 255, 0.2));
            border: 1px solid rgba(0, 217, 255, 0.3);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .profile-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .profile-header p {
            color: #b0b0e0;
            font-size: 1.1rem;
        }

        .profile-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-card {
            background: var(--card-bg);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .section-header {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.15), rgba(128, 0, 255, 0.15));
            border-bottom: 1px solid rgba(0, 217, 255, 0.3);
            padding: 1.5rem;
        }

        .section-header h2 {
            font-size: 1.5rem;
            color: white;
            margin: 0;
        }

        .section-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            background: rgba(0, 217, 255, 0.05);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 8px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 10px rgba(0, 217, 255, 0.3);
            background: rgba(0, 217, 255, 0.1);
        }

        .form-input::placeholder {
            color: #808080;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .error-text {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        .success-text {
            color: #10b981;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.875rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--dark);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(0, 217, 255, 0.5);
        }

        .btn-secondary {
            background: transparent;
            border: 1px solid rgba(0, 217, 255, 0.5);
            color: var(--primary);
        }

        .btn-secondary:hover {
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(0, 217, 255, 0.3);
            background: rgba(0, 217, 255, 0.05);
        }

        .btn-danger {
            background: transparent;
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #ef4444;
        }

        .btn-danger:hover {
            border-color: #ef4444;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.3);
            background: rgba(239, 68, 68, 0.05);
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border-left: 4px solid;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-left-color: #10b981;
            color: #10b981;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: #ef4444;
            color: #ef4444;
        }

        .profile-info {
            color: #b0b0e0;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .profile-header h1 {
                font-size: 1.75rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <x-slot name="header">
        <div class="profile-header">
            <h1>👤 Account Settings</h1>
            <p>Manage your profile information and preferences</p>
        </div>
    </x-slot>

    <div class="profile-container">
        <div class="profile-content">
            <!-- Profile Information -->
            <div class="section-card">
                <div class="section-header">
                    <h2>Profile Information</h2>
                </div>
                <div class="section-body">
                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success">
                            ✓ Your profile has been updated successfully.
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label">Full Name</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name', auth()->user()->name) }}"
                                    class="form-input" 
                                    required
                                >
                                @error('name')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email', auth()->user()->email) }}"
                                    class="form-input" 
                                    required
                                >
                                @error('email')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                    class="form-input"
                                    placeholder="+63 900 000 0000"
                                >
                                @error('phone')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="address" class="form-label">Address</label>
                                <input 
                                    type="text" 
                                    id="address" 
                                    name="address" 
                                    value="{{ old('address', auth()->user()->address ?? '') }}"
                                    class="form-input"
                                    placeholder="Your address"
                                >
                                @error('address')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="section-card">
                <div class="section-header">
                    <h2>Change Password</h2>
                </div>
                <div class="section-body">
                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success">
                            ✓ Your password has been changed successfully.
                        </div>
                    @endif

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input 
                                type="password" 
                                id="current_password" 
                                name="current_password" 
                                class="form-input" 
                                required
                                placeholder="••••••••"
                            >
                            @error('current_password')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="password" class="form-label">New Password</label>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="form-input" 
                                    required
                                    placeholder="••••••••"
                                >
                                @error('password')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    class="form-input" 
                                    required
                                    placeholder="••••••••"
                                >
                                @error('password_confirmation')
                                    <div class="error-text">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <p class="profile-info">
                            Password must be at least 8 characters and contain uppercase, lowercase, and numbers.
                        </p>

                        <div class="button-group">
                            <button type="submit" class="btn btn-primary">Update Password</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Actions -->
            <div class="section-card">
                <div class="section-header">
                    <h2>Account Actions</h2>
                </div>
                <div class="section-body">
                    <div style="margin-bottom: 2rem;">
                        <h3 style="color: white; margin-bottom: 0.5rem;">Delete Account</h3>
                        <p class="profile-info">
                            Once you delete your account, there is no going back. Please be certain.
                        </p>
                    </div>

                    <div class="button-group">
                        <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
