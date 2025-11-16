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

        .cart-container {
            background: linear-gradient(135deg, var(--dark) 0%, var(--darker) 50%, #1a0033 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .cart-header {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.2), rgba(128, 0, 255, 0.2));
            border: 1px solid rgba(0, 217, 255, 0.3);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .cart-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cart-header p {
            color: #b0b0e0;
            font-size: 1rem;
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

        .cart-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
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

        .product-cell {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            background: rgba(0, 217, 255, 0.05);
        }

        .product-info h3 {
            color: white;
            margin-bottom: 0.25rem;
            font-size: 1rem;
        }

        .product-info p {
            font-size: 0.85rem;
            color: #808080;
        }

        .qty-input {
            width: 70px;
            padding: 0.5rem;
            background: rgba(0, 217, 255, 0.1);
            border: 1px solid rgba(0, 217, 255, 0.3);
            color: white;
            border-radius: 5px;
            text-align: center;
            font-size: 0.9rem;
        }

        .qty-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 10px rgba(0, 217, 255, 0.3);
        }

        .price-cell {
            color: var(--primary);
            font-weight: 600;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .btn-update {
            background: var(--primary);
            color: var(--dark);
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

        .cart-footer {
            padding: 1rem;
            border-top: 1px solid rgba(0, 217, 255, 0.1);
            text-align: right;
        }

        .clear-cart {
            color: #808080;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .clear-cart:hover {
            color: var(--secondary);
        }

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
            font-size: 0.9rem;
        }

        .summary-divider {
            border-top: 1px solid rgba(0, 217, 255, 0.3);
            margin: 1rem 0;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 1.4rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 1.5rem;
            text-shadow: 0 0 10px rgba(0, 217, 255, 0.3);
        }

        .btn-checkout {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--dark);
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }

        .btn-checkout:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.6);
        }

        .btn-checkout:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-continue {
            width: 100%;
            padding: 0.875rem;
            background: transparent;
            border: 2px solid rgba(0, 217, 255, 0.4);
            color: var(--primary);
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
            font-size: 1rem;
        }

        .btn-continue:hover {
            border-color: var(--primary);
            box-shadow: 0 0 20px rgba(0, 217, 255, 0.4);
            background: rgba(0, 217, 255, 0.05);
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--card-bg);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 15px;
            max-width: 600px;
            margin: 0 auto;
        }

        .empty-cart .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .empty-cart h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: white;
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

        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
            }

            .cart-table th, .cart-table td {
                padding: 0.75rem;
                font-size: 0.85rem;
            }

            .product-image {
                width: 60px;
                height: 60px;
            }

            .cart-header h1 {
                font-size: 1.75rem;
            }
        }
    </style>

     <?php $__env->slot('header', null, []); ?> 
        <div class="cart-header">
            <h1>🛒 Shopping Cart</h1>
            <p>Review your items and proceed to checkout</p>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="cart-container">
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
                                        <div class="product-cell">
                                            <img src="<?php echo e($item['product']->image); ?>" alt="<?php echo e($item['product']->name); ?>" class="product-image">
                                            <div class="product-info">
                                                <h3><?php echo e($item['product']->name); ?></h3>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="price-cell">₱<?php echo e(number_format($item['product']->price, 2)); ?></td>
                                    <td>
                                        <form action="<?php echo e(route('cart.update', $productId)); ?>" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                            <?php echo csrf_field(); ?>
                                            <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" max="100" class="qty-input">
                                            <button type="submit" class="btn btn-update">Update</button>
                                        </form>
                                    </td>
                                    <td class="price-cell">₱<?php echo e(number_format($item['subtotal'], 2)); ?></td>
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
                    <div class="cart-footer">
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
                        <span><?php echo e(array_sum(array_column($cartItems, 'quantity'))); ?></span>
                    </div>

                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    
                    <div class="summary-divider"></div>
                    
                    <div class="total-row">
                        <span>Total:</span>
                        <span>₱<?php echo e(number_format($cartTotal, 2)); ?></span>
                    </div>

                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('checkout.index')); ?>" class="btn-checkout">
                            🛒 Proceed to Checkout →
                        </a>
                    <?php else: ?>
                        <p style="text-align: center; color: #b0b0e0; margin-bottom: 1rem; font-size: 0.9rem;">
                            <a href="<?php echo e(route('login')); ?>" style="color: var(--primary); text-decoration: none;">Login</a> or 
                            <a href="<?php echo e(route('register')); ?>" style="color: var(--primary); text-decoration: none;">register</a> to checkout
                        </p>
                        <button class="btn-checkout" disabled>🛒 Proceed to Checkout →</button>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views/cart/index.blade.php ENDPATH**/ ?>