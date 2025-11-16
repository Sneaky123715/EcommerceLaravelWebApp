<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - TechHub</title>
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
            position: sticky;
            top: 0;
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

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border: 1px solid;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.2);
            border-color: #10b981;
            color: #10b981;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.2);
            border-color: #ef4444;
            color: #ef4444;
        }

        .cart-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
        }

        .cart-items {
            background: var(--card-bg);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table thead {
            background: rgba(0, 217, 255, 0.1);
            border-bottom: 2px solid rgba(0, 217, 255, 0.3);
        }

        .cart-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--primary);
        }

        .cart-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(0, 217, 255, 0.1);
        }

        .cart-table tr:last-child td {
            border-bottom: none;
        }

        .product-info h3 {
            color: white;
            margin-bottom: 0.25rem;
        }

        .product-info p {
            font-size: 0.85rem;
            color: #808080;
        }

        .qty-input {
            width: 60px;
            padding: 0.5rem;
            background: rgba(0, 217, 255, 0.1);
            border: 1px solid rgba(0, 217, 255, 0.3);
            color: white;
            border-radius: 5px;
            text-align: center;
        }

        .qty-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 10px rgba(0, 217, 255, 0.3);
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }

        .btn-update {
            background: var(--primary);
            color: var(--dark);
            font-size: 0.8rem;
        }

        .btn-update:hover {
            box-shadow: 0 0 15px rgba(0, 217, 255, 0.5);
        }

        .btn-remove {
            color: var(--secondary);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .btn-remove:hover {
            text-shadow: 0 0 10px rgba(255, 0, 110, 0.5);
        }

        .clear-cart {
            padding: 0.5rem 0;
            color: #808080;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
            margin-top: 1rem;
        }

        .clear-cart:hover {
            color: var(--secondary);
        }

        /* Order Summary */
        .order-summary {
            background: var(--card-bg);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 15px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .order-summary h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: white;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            color: #b0b0e0;
        }

        .summary-row span:last-child {
            text-align: right;
        }

        .summary-divider {
            border-top: 1px solid rgba(0, 217, 255, 0.3);
            margin: 1rem 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 1.5rem;
            text-shadow: 0 0 10px rgba(0, 217, 255, 0.3);
        }

        .btn-checkout {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--dark);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(0, 217, 255, 0.5);
        }

        .btn-checkout:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-continue {
            width: 100%;
            padding: 0.75rem;
            background: transparent;
            border: 2px solid rgba(0, 217, 255, 0.3);
            color: var(--primary);
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-continue:hover {
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(0, 217, 255, 0.3);
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--card-bg);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 15px;
        }

        .empty-cart .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .empty-cart h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .empty-cart p {
            color: #b0b0e0;
            margin-bottom: 1.5rem;
        }

        .btn-back-shop {
            padding: 0.75rem 2rem;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--dark);
            border: none;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-back-shop:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(0, 217, 255, 0.5);
        }

        footer {
            background: rgba(10, 14, 39, 0.9);
            border-top: 1px solid rgba(0, 217, 255, 0.2);
            padding: 2rem;
            text-align: center;
            color: #808080;
            margin-top: 3rem;
        }

        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
            }

            .cart-table th, .cart-table td {
                padding: 0.75rem;
                font-size: 0.9rem;
            }

            h1 {
                font-size: 1.75rem;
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
                <a href="<?php echo e(route('cart.index')); ?>">Cart</a>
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

    <div class="container">
        <h1>🛒 Shopping Cart</h1>

        <?php if(session('success')): ?>
            <div class="alert alert-success">✓ <?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-error">✗ <?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php if(count($cartItems) > 0): ?>
            <div class="cart-content">
                <!-- Cart Items -->
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $productId => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="product-info">
                                            <h3><?php echo e($item['product']->name); ?></h3>
                                            <?php if($item['product']->category): ?>
                                                <p><?php echo e($item['product']->category->name); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>₱<?php echo e(number_format($item['product']->price, 2)); ?></td>
                                    <td>
                                        <form action="<?php echo e(route('cart.update', $productId)); ?>" method="POST" style="display: flex; gap: 0.5rem;">
                                            <?php echo csrf_field(); ?>
                                            <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" max="<?php echo e($item['product']->stock); ?>" class="qty-input">
                                            <button type="submit" class="btn btn-update">Update</button>
                                        </form>
                                    </td>
                                    <td>₱<?php echo e(number_format($item['subtotal'], 2)); ?></td>
                                    <td>
                                        <form action="<?php echo e(route('cart.remove', $productId)); ?>" method="POST" style="display: inline;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn-remove">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    <div style="padding: 1rem;">
                        <form action="<?php echo e(route('cart.clear')); ?>" method="POST" onsubmit="return confirm('Clear entire cart?');" style="display: inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="clear-cart">🗑️ Clear Cart</button>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>₱<?php echo e(number_format($cartTotal, 2)); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Items:</span>
                        <span><?php echo e(array_sum(session('cart', []))); ?></span>
                    </div>
                    
                    <div class="summary-divider"></div>
                    
                    <div class="total-row">
                        <span>Total:</span>
                        <span>₱<?php echo e(number_format($cartTotal, 2)); ?></span>
                    </div>

                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('checkout.checkout')); ?>" class="btn-checkout">
                            Proceed to Checkout →
                        </a>
                    <?php else: ?>
                        <p style="text-align: center; color: #b0b0e0; margin-bottom: 1rem; font-size: 0.9rem;">
                            <a href="<?php echo e(route('login')); ?>" style="color: var(--primary); text-decoration: none;">Login</a> or 
                            <a href="<?php echo e(route('register')); ?>" style="color: var(--primary); text-decoration: none;">register</a> to checkout
                        </p>
                        <button class="btn-checkout" disabled>Proceed to Checkout →</button>
                    <?php endif; ?>

                    <a href="<?php echo e(route('shop.index')); ?>" class="btn-continue">Continue Shopping</a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <div class="icon">🛒</div>
                <h2>Your cart is empty</h2>
                <p>Start shopping to add items to your cart!</p>
                <a href="<?php echo e(route('shop.index')); ?>" class="btn-back-shop">Back to Shop</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 TechHub. All rights reserved.</p>
    </footer>
</body>
</html>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\cart\index.blade.php ENDPATH**/ ?>