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
    <style>
        :root {
            --primary: #00d9ff;
            --secondary: #ff006e;
            --accent: #8000ff;
        }

        .dashboard-container {
            background: linear-gradient(135deg, #0a0e27 0%, #050811 50%, #1a0033 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .welcome-section {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.2), rgba(128, 0, 255, 0.2));
            border: 1px solid rgba(0, 217, 255, 0.3);
            padding: 3rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            backdrop-filter: blur(10px);
        }

        .welcome-section h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-section p {
            color: #b0b0e0;
            font-size: 1.1rem;
        }

        .cta-button {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.875rem 2rem;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: #0a0e27;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.4);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(0, 217, 255, 0.3);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: all 0.4s;
        }

        .stat-card:hover {
            border-color: var(--primary);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.3);
            transform: translateY(-5px);
        }

        .stat-card .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .stat-card .label {
            color: #808080;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .stat-card .value {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary);
            text-shadow: 0 0 10px rgba(0, 217, 255, 0.3);
        }

        .quick-actions {
            margin-bottom: 3rem;
        }

        .quick-actions h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: white;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(0, 217, 255, 0.3);
            padding: 2rem;
            border-radius: 15px;
            text-decoration: none;
            color: inherit;
            transition: all 0.4s;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            cursor: pointer;
        }

        .action-card:hover {
            border-color: var(--primary);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.3);
            transform: translateY(-5px);
        }

        .action-card .icon {
            font-size: 2.5rem;
            flex-shrink: 0;
        }

        .action-card .content h3 {
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
            color: white;
        }

        .action-card .content p {
            color: #808080;
            font-size: 0.9rem;
        }

        .action-card .arrow {
            margin-left: auto;
            font-size: 1.5rem;
            transition: transform 0.3s;
        }

        .action-card:hover .arrow {
            transform: translateX(5px);
        }

        .featured-section {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.1), rgba(128, 0, 255, 0.1));
            border: 1px solid rgba(0, 217, 255, 0.3);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .featured-section h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: white;
        }

        .featured-section p {
            color: #b0b0e0;
            margin-bottom: 1rem;
        }

        .features-list {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }

        .features-list div {
            color: var(--primary);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .welcome-section {
                padding: 2rem;
            }

            .welcome-section h1 {
                font-size: 1.75rem;
            }

            .stats-grid, .actions-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="dashboard-container">
         <?php $__env->slot('header', null, []); ?> 
            <div class="welcome-section">
                <h1>Welcome, <?php echo e(Auth::user()->name); ?>! 👋</h1>
                <p>Your Premium Tech Hub Dashboard</p>
                <a href="<?php echo e(route('shop.index')); ?>" class="cta-button">Explore Shop →</a>
            </div>
         <?php $__env->endSlot(); ?>

        <div class="max-w-7xl mx-auto">
            <!-- Stats Section -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon">🛒</div>
                    <div class="label">Total Products</div>
                    <div class="value"><?php echo e(\App\Models\Product::count()); ?></div>
                </div>

                <div class="stat-card">
                    <div class="icon">📦</div>
                    <div class="label">Your Orders</div>
                    <div class="value"><?php echo e(Auth::user()->orders()->count() ?? 0); ?></div>
                </div>

                <div class="stat-card">
                    <div class="icon">⭐</div>
                    <div class="label">Wishlist Items</div>
                    <div class="value">0</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="actions-grid">
                    <a href="<?php echo e(route('shop.index')); ?>" class="action-card">
                        <div class="icon">🏬</div>
                        <div class="content">
                            <h3>Browse Shop</h3>
                            <p>Explore our premium tech collection</p>
                        </div>
                        <div class="arrow">→</div>
                    </a>

                    <a href="<?php echo e(route('cart.index')); ?>" class="action-card">
                        <div class="icon">🛍️</div>
                        <div class="content">
                            <h3>View Cart</h3>
                            <p>Check your shopping cart items</p>
                        </div>
                        <div class="arrow">→</div>
                    </a>

                    <a href="<?php echo e(route('orders.my')); ?>" class="action-card">
                        <div class="icon">📋</div>
                        <div class="content">
                            <h3>My Orders</h3>
                            <p>Track your purchase history</p>
                        </div>
                        <div class="arrow">→</div>
                    </a>

                    <a href="<?php echo e(route('profile.edit')); ?>" class="action-card">
                        <div class="icon">👤</div>
                        <div class="content">
                            <h3>Profile Settings</h3>
                            <p>Manage your account details</p>
                        </div>
                        <div class="arrow">→</div>
                    </a>
                </div>
            </div>

            <!-- Featured Message -->
            <div class="featured-section">
                <h3>🌟 Premium Tech Hub 🌟</h3>
                <p>Discover cutting-edge gaming gear, high-performance laptops, and premium audio equipment. Every product is carefully selected for quality and performance.</p>
                <div class="features-list">
                    <div>✓ Premium Quality</div>
                    <div>✓ Fast Shipping</div>
                    <div>✓ 30-Day Returns</div>
                </div>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\dashboard.blade.php ENDPATH**/ ?>