<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - TechHub</title>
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
                radial-gradient(circle at 80% 80%, rgba(255, 0, 110, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        /* Navigation */
        nav {
            background: rgba(10, 14, 39, 0.8);
            border-bottom: 2px solid rgba(0, 217, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            sticky: top;
            z-index: 100;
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
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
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

        .cart-badge {
            position: relative;
            display: inline-block;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }

        /* Hero */
        .shop-hero {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.2), rgba(128, 0, 255, 0.2));
            border-bottom: 2px solid rgba(0, 217, 255, 0.3);
            padding: 3rem 2rem;
            text-align: center;
        }

        .shop-hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .shop-hero p {
            color: #b0b0e0;
            font-size: 1.1rem;
        }

        /* Products Section */
        .shop-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .product-card {
            background: var(--card-bg);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s ease;
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            border-color: var(--primary);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.3);
            transform: translateY(-10px);
        }

        .product-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.1), rgba(128, 0, 255, 0.1));
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, transparent, rgba(0, 217, 255, 0.2));
            pointer-events: none;
        }

        .product-content {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 1rem;
            font-weight: 600;
            color: white;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 1rem;
            text-shadow: 0 0 10px rgba(0, 217, 255, 0.3);
        }

        .product-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: auto;
        }

        .btn-add {
            flex: 1;
            padding: 0.75rem;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--dark);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(0, 217, 255, 0.5);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #b0b0e0;
        }

        .empty-state .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        footer {
            background: rgba(10, 14, 39, 0.9);
            border-top: 1px solid rgba(0, 217, 255, 0.2);
            padding: 2rem;
            text-align: center;
            color: #808080;
        }

        @media (max-width: 768px) {
            .shop-hero h1 {
                font-size: 2rem;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 1rem;
            }

            nav .nav-links {
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-content">
            <a href="/" class="logo">⚡ TechHub</a>
            <div class="nav-links">
                <a href="<?php echo e(route('shop.index')); ?>">Shop</a>
                <a href="<?php echo e(route('cart.index')); ?>" class="cart-badge">
                    🛒 Cart
                    <?php $cartCount = array_sum(session('cart', [])) ?>
                    <?php if($cartCount > 0): ?>
                        <span class="cart-count"><?php echo e($cartCount); ?></span>
                    <?php endif; ?>
                </a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Login</a>
                    <a href="<?php echo e(route('register')); ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <div class="shop-hero">
        <h1>Premium Tech Marketplace</h1>
        <p>Discover cutting-edge gaming gear, powerful laptops, and premium audio equipment</p>
    </div>

    <!-- Products -->
    <div class="shop-container">
        <?php if(session('success')): ?>
            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; color: #10b981;">
                ✓ <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; color: #ef4444;">
                ✗ <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($products->count() > 0): ?>
            <div class="products-grid">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if($product->image_url): ?>
                                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, rgba(0, 217, 255, 0.2), rgba(128, 0, 255, 0.2)); display: flex; align-items: center; justify-content: center; color: #e0e0ff; text-align: center; padding: 1rem;">
                                    <span>📦<br><?php echo e($product->name); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-content">
                            <h3 class="product-name"><?php echo e($product->name); ?></h3>
                            <div class="product-price">₱<?php echo e(number_format($product->price, 2)); ?></div>
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="margin-top: auto;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn-add">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <div style="display: flex; justify-content: center; gap: 1rem; margin-top: 3rem;">
                <?php echo e($products->links()); ?>

            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="icon">🛒</div>
                <h2>No Products Available</h2>
                <p>Check back soon for amazing tech products!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 TechHub. All rights reserved.</p>
    </footer>
</body>
</html>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\shop\index.blade.php ENDPATH**/ ?>