<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'TechHub')); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        :root {
            --primary: #00d9ff;
            --secondary: #ff006e;
            --accent: #8000ff;
            --dark: #0a0e27;
            --darker: #050811;
            --card-bg: rgba(15, 23, 42, 0.6);
        }

        html, body {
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
                radial-gradient(circle at 20% 50%, rgba(0, 217, 255, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 0, 110, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        main {
            position: relative;
            z-index: 10;
        }

        /* Navigation Styles */
        nav {
            background: rgba(10, 14, 39, 0.8);
            border-bottom: 2px solid rgba(0, 217, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 2px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: #e0e0ff;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: var(--primary);
            text-shadow: 0 0 10px rgba(0, 217, 255, 0.6);
        }

        /* Header Styles */
        .premium-header {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.1), rgba(128, 0, 255, 0.1));
            border-bottom: 2px solid rgba(0, 217, 255, 0.3);
            padding: 2rem;
            backdrop-filter: blur(10px);
        }

        .premium-header h1 {
            font-size: 2rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .premium-header h2 {
            color: #b0b0e0;
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }

        /* Card Styles */
        .card-luxury {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 217, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border-radius: 15px;
        }

        .card-luxury:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 48px rgba(0, 217, 255, 0.2);
            border-color: rgba(0, 217, 255, 0.6);
        }

        /* Footer Styles */
        footer {
            background: rgba(10, 14, 39, 0.9);
            border-top: 1px solid rgba(0, 217, 255, 0.2);
            padding: 2rem;
            text-align: center;
            color: #808080;
            margin-top: 3rem;
            position: relative;
            z-index: 10;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                padding: 1rem;
            }

            .nav-content {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .premium-header {
                padding: 1.5rem;
            }

            .premium-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</head>
<body>
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav>
            <div class="nav-content">
                <a href="/" class="nav-logo">TechHub</a>
                <div class="nav-links">
                    <a href="<?php echo e(route('shop.index')); ?>">Shop</a>
                    <a href="<?php echo e(route('cart.index')); ?>">Cart</a>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" style="background: none; border: none; color: #e0e0ff; cursor: pointer; transition: all 0.3s;">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>">Login</a>
                        <a href="<?php echo e(route('register')); ?>">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        <?php if(isset($header)): ?>
            <header class="premium-header">
                <div class="max-w-7xl mx-auto">
                    <?php echo e($header); ?>

                </div>
            </header>
        <?php endif; ?>

        <!-- Page Content -->
        <main>
            <?php echo e($slot ?? ''); ?>

        </main>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 TechHub. All rights reserved. | Premium Tech Marketplace</p>
    </footer>
</body>
</html>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\layouts\app.blade.php ENDPATH**/ ?>