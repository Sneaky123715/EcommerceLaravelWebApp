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
            --dark: #0a0e27;
            --darker: #050811;
            --card-bg: rgba(15, 23, 42, 0.6);
        }

        .shop-container {
            background: linear-gradient(135deg, #0a0e27 0%, #050811 50%, #1a0033 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .shop-header {
            background: linear-gradient(135deg, rgba(0, 217, 255, 0.2), rgba(128, 0, 255, 0.2));
            border: 1px solid rgba(0, 217, 255, 0.3);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .shop-header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .shop-header p {
            color: #b0b0e0;
            font-size: 1.1rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-card {
            background: var(--card-bg);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 15px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-card:hover {
            border-color: var(--primary);
            box-shadow: 0 0 30px rgba(0, 217, 255, 0.3);
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: rgba(0, 217, 255, 0.05);
        }

        .product-info {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            margin-bottom: 0.75rem;
            line-height: 1.4;
            min-height: 2.8em;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary);
            text-shadow: 0 0 10px rgba(0, 217, 255, 0.3);
            margin-bottom: 1rem;
        }

        .product-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: auto;
        }

        .btn {
            flex: 1;
            padding: 0.75rem 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-add-cart {
            background: linear-gradient(45deg, var(--primary), var(--accent));
            color: var(--dark);
        }

        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px rgba(0, 217, 255, 0.5);
        }

        .btn-wishlist {
            background: transparent;
            border: 1px solid rgba(255, 0, 110, 0.5);
            color: var(--secondary);
        }

        .btn-wishlist:hover {
            border-color: var(--secondary);
            box-shadow: 0 0 15px rgba(255, 0, 110, 0.3);
            background: rgba(255, 0, 110, 0.1);
        }

        @media (max-width: 768px) {
            .shop-header h1 {
                font-size: 1.75rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

     <?php $__env->slot('header', null, []); ?> 
        <div class="shop-header">
            <h1>🛍️ Featured Products</h1>
            <p>Discover our premium selection of gaming gear and tech equipment</p>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="shop-container">
        <div class="max-w-7xl mx-auto">
            <div class="products-grid">
                <!-- M75 Keyboard -->
                <div class="product-card">
                    <img src="https://rkgamingstore.com/cdn/shop/files/RKROYALKLUDGEM7575_GasketMountWirelessGamingKeyboard_2.png?v=1758185283&width=713" alt="M75 75% Wireless Gaming Keyboard" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">M75 75% Wireless Gaming Keyboard</h3>
                        <div class="product-price">₱3,600.00</div>
                        <div class="product-actions">
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="flex: 1;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="1">
                                <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                            </form>
                            <button class="btn btn-wishlist">♡</button>
                        </div>
                    </div>
                </div>

                <!-- Airpod Pro Gen 2 -->
                <div class="product-card">
                    <img src="https://images.offerup.com/MxMGeSPx918vQ4l4h4a-bmMU_EI=/865x573/23c1/23c15f32de244c75833e169dec1f62ee.jpg" alt="Airpod Pro Gen 2" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Airpod Pro Gen 2</h3>
                        <div class="product-price">₱5,000.00</div>
                        <div class="product-actions">
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="flex: 1;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="2">
                                <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                            </form>
                            <button class="btn btn-wishlist">♡</button>
                        </div>
                    </div>
                </div>

                <!-- DELL Optiplex -->
                <div class="product-card">
                    <img src="https://images-cdn.ubuy.co.in/65f1abea6f15032e663e11fe-dell-optiplex-7040-desktop-computer-pc.jpg" alt="DELL Optiplex 7040" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">DELL Optiplex 7040 Desktop Computer PC</h3>
                        <div class="product-price">₱7,500.00</div>
                        <div class="product-actions">
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="flex: 1;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="3">
                                <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                            </form>
                            <button class="btn btn-wishlist">♡</button>
                        </div>
                    </div>
                </div>

                <!-- Logitech G502 -->
                <div class="product-card">
                    <img src="https://www.itech.ph/wp-content/uploads/2020/09/LOGITECH-G502-LIGHTSPEED-WIRELESS-GAMING-MOUSE.png" alt="Logitech G502" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Logitech G502 Lightspeed Wireless Gaming Mouse</h3>
                        <div class="product-price">₱5,000.00</div>
                        <div class="product-actions">
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="flex: 1;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="4">
                                <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                            </form>
                            <button class="btn btn-wishlist">♡</button>
                        </div>
                    </div>
                </div>

                <!-- MSI MPG B550 -->
                <div class="product-card">
                    <img src="https://boxxe.com/media/catalog/product/1/4/1455dcd08cc9fbea7d9bada13ffe38865da6b640.jpg?optimize=medium&bg-color=255,255,255&fit=bounds&height=&width=&canvas=:" alt="MSI MPG B550" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">MSI MPG B550 Gaming Plus AMD B550 Socket AM4 ATX</h3>
                        <div class="product-price">₱8,200.00</div>
                        <div class="product-actions">
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="flex: 1;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="5">
                                <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                            </form>
                            <button class="btn btn-wishlist">♡</button>
                        </div>
                    </div>
                </div>

                <!-- PS5 Pro -->
                <div class="product-card">
                    <img src="https://ecommerce.datablitz.com.ph/cdn/shop/files/zdgnzxfdgnxdfghnm_700x.jpg?v=1732255069" alt="PS5 Pro Console" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Sony PlayStation PS5 Pro Console Digital Version 2TB</h3>
                        <div class="product-price">₱44,150.00</div>
                        <div class="product-actions">
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="flex: 1;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="6">
                                <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                            </form>
                            <button class="btn btn-wishlist">♡</button>
                        </div>
                    </div>
                </div>

                <!-- ASUS ROG Strix -->
                <div class="product-card">
                    <img src="https://ecommerce.datablitz.com.ph/cdn/shop/files/h732_8_529430f6-6425-4bab-b18d-d46b5c3b4889_700x.jpg?v=1747620252" alt="ASUS ROG Strix Scar 16" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">Asus ROG Strix Scar 16 Gaming Laptop | 16" 2.5K | Core Ultra 9 275HX | 32GB RAM | 2TB SSD | RTX 5080</h3>
                        <div class="product-price">₱243,995.00</div>
                        <div class="product-actions">
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" style="flex: 1;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="7">
                                <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                            </form>
                            <button class="btn btn-wishlist">♡</button>
                        </div>
                    </div>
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
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views/shop/index.blade.php ENDPATH**/ ?>