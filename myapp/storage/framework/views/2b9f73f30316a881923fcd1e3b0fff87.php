<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #00d9ff;
            --secondary: #ff006e;
            --accent: #8000ff;
            --dark: #0a0e27;
            --darker: #050811;
        }

        body {
            background: linear-gradient(135deg, var(--dark) 0%, var(--darker) 50%, #1a0033 100%);
            color: #e0e0ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(0, 217, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 0, 110, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(128, 0, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .auth-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(0, 217, 255, 0.3);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem 2rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 0 50px rgba(0, 217, 255, 0.2);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-section h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem;
            font-weight: 700;
            letter-spacing: 3px;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            margin-top: -0.5rem;
        }

        .logo-section p {
            color: #b0b0e0;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: #e0e0ff;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem;
            background: rgba(0, 217, 255, 0.05);
            border: 2px solid rgba(0, 217, 255, 0.2);
            border-radius: 8px;
            color: white;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(0, 217, 255, 0.3);
            background: rgba(0, 217, 255, 0.1);
        }

        .form-input::placeholder {
            color: #808080;
        }

        .error-text {
            color: #ff006e;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: 1.1rem;
            height: 1.1rem;
            cursor: pointer;
            accent-color: var(--primary);
        }

        .checkbox-group label {
            color: #b0b0e0;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-submit {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--dark);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .form-divider {
            text-align: center;
            color: #808080;
            margin: 1.5rem 0;
            font-size: 0.9rem;
        }

        .form-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            font-size: 0.9rem;
        }

        .form-links a {
            color: var(--primary);
            text-decoration: none;
            transition: all 0.3s;
        }

        .form-links a:hover {
            text-shadow: 0 0 10px rgba(0, 217, 255, 0.5);
        }

        .divider {
            color: #808080;
        }

        .recaptcha-wrapper {
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: center;
        }

        .g-recaptcha {
            transform: scale(0.9);
            transform-origin: 0 0;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 2rem 1.5rem;
            }

            .logo-section h1 {
                font-size: 1.5rem;
            }

            .form-input {
                padding: 0.75rem;
            }
        }
    </style>

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php echo $__env->yieldPushContent('head-scripts'); ?>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="logo-section">
                <h1>TechHub</h1>
                <p>Premium Tech Marketplace</p>
            </div>

            <?php echo e($slot); ?>

        </div>
    </div>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\layouts\guest.blade.php ENDPATH**/ ?>