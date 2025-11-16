<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechHub - Premium Tech Marketplace</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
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
            --card-bg: rgba(15, 23, 42, 0.6);
            --glow: 0 0 20px rgba(0, 217, 255, 0.5);
        }

        body {
            background: linear-gradient(135deg, var(--dark) 0%, var(--darker) 50%, #1a0033 100%);
            color: #e0e0ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Animated background */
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
            animation: drift 15s ease-in-out infinite;
        }

        @keyframes drift {
            0%, 100% { opacity: 1; }
            50% { opacity: 1.2; }
        }

        /* Stars */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(2px 2px at 20px 30px, #eee, rgba(0,0,0,0)),
                radial-gradient(2px 2px at 60px 70px, #fff, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 50px 50px, #ddd, rgba(0,0,0,0)),
                radial-gradient(1px 1px at 130px 80px, #fff, rgba(0,0,0,0)),
                radial-gradient(2px 2px at 90px 10px, #eee, rgba(0,0,0,0));
            background-repeat: repeat;
            background-size: 200px 200px;
            pointer-events: none;
            z-index: -1;
            opacity: 0.4;
        }

        .container {
            position: relative;
            z-index: 10;
        }

        /* Navigation */
        nav {
            background: rgba(10, 14, 39, 0.8);
            border-bottom: 2px solid rgba(0, 217, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav .nav-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav .logo {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        nav .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        nav a, nav button {
            color: #e0e0ff;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 0.95rem;
        }

        nav a:hover {
            color: var(--primary);
            text-shadow: 0 0 10px rgba(0, 217, 255, 0.6);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            text-align: center;
        }

        .hero-content {
            max-width: 900px;
            animation: fadeInUp 1s ease-out;
        }

        .hero-badge {
            display: inline-block;
            background: linear-gradient(45deg, rgba(0, 217, 255, 0.2), rgba(128, 0, 255, 0.2));
            border: 1px solid rgba(0, 217, 255, 0.5);
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-size: 0.9rem;
            margin-bottom: 2rem;
            animation: pulse-border 3s ease-in-out infinite;
        }

        @keyframes pulse-border {
            0%, 100% { box-shadow: 0 0 10px rgba(0, 217, 255, 0.3); }
            50% { box-shadow: 0 0 20px rgba(0, 217, 255, 0.6); }
        }

        .hero h1 {
            font-size: 5rem;
            font-weight: 900;
            margin: 1rem 0;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent), var(--primary));
            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientFlow 8s ease infinite;
            line-height: 1.1;
        }

        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .hero p {
            font-size: 1.3rem;
            color: #b0b0e0;
            margin-bottom: 3rem;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .btn {
            padding: 1rem 2.5rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--dark);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 50px rgba(0, 217, 255, 0.7);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            box-shadow: inset 0 0 20px rgba(0, 217, 255, 0.1);
        }

        .btn-secondary:hover {
            background: rgba(0, 217, 255, 0.1);
            box-shadow: inset 0 0 20px rgba(0, 217, 255, 0.3), 0 0 30px rgba(0, 217, 255, 0.4);
            transform: translateY(-3px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .glow-text {
            text-shadow: 0 0 20px rgba(0, 217, 255, 0.5), 0 0 40px rgba(128, 0, 255, 0.3);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 5rem;
            padding: 0 2rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .feature-card {
            background: var(--card-bg);
            border: 1px solid rgba(0, 217, 255, 0.3);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: all 0.4s ease;
            text-align: center;
        }

        .feature-card:hover {
            border-color: var(--primary);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.3);
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .feature-card p {
            color: #b0b0e0;
            line-height: 1.6;
        }

        footer {
            background: rgba(10, 14, 39, 0.9);
            border-top: 1px solid rgba(0, 217, 255, 0.2);
            padding: 2rem;
            text-align: center;
            color: #808080;
            margin-top: 5rem;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            nav .nav-links {
                gap: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-content">
            <a href="/" class="logo">
                <span>⚡</span>
                <span>TechHub</span>
            </a>
            <div class="nav-links">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <a href="<?php echo e(route('shop.index')); ?>">Shop</a>
                    <a href="<?php echo e(route('cart.index')); ?>">Cart</a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-primary" style="padding: 0.5rem 1.5rem; font-size: 0.9rem;">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container">
        <div class="hero">
            <div class="hero-content">
                <div class="hero-badge">✨ Premium Tech Marketplace</div>
                <h1 class="glow-text">Experience the Future of Tech</h1>
                <p>Discover cutting-edge gaming peripherals, laptops, and premium tech gadgets. Curated for performance, crafted for excellence.</p>
                
                <div class="hero-buttons">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-primary">Go to Dashboard →</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('shop.index')); ?>" class="btn btn-primary">Explore Shop →</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn btn-secondary">Create Account +</a>
                    <?php endif; ?>
                </div>

                <!-- Features -->
                <div class="features">
                    <div class="feature-card">
                        <div class="feature-icon">🎮</div>
                        <h3>Gaming Gear</h3>
                        <p>High-performance keyboards, mice, and peripherals for competitive gaming</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">💻</div>
                        <h3>Premium Laptops</h3>
                        <p>Powerful workstations and gaming laptops from top manufacturers</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🎧</div>
                        <h3>Audio Excellence</h3>
                        <p>Premium audio equipment and wireless technology</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 TechHub. All rights reserved. | Premium Tech Marketplace</p>
    </footer>
</body>
</html>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\welcome.blade.php ENDPATH**/ ?>