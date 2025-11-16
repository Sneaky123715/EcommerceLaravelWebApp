<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
    <!-- Product Image -->
    <div class="h-48 bg-gradient-to-br from-yellow-300 to-yellow-500 flex items-center justify-center overflow-hidden">
        <?php if($product->image): ?>
            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
        <?php elseif($product->image_url): ?>
            <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
        <?php else: ?>
            <span class="text-white font-semibold text-center px-4 text-sm">🍽️ <?php echo e($product->name); ?></span>
        <?php endif; ?>
    </div>

    <!-- Product Info -->
    <div class="p-4">
        <h3 class="font-bold text-lg text-gray-900 mb-2"><?php echo e($product->name); ?></h3>
        
        <?php if($product->category): ?>
            <p class="text-sm text-blue-600 font-semibold mb-2">📁 <?php echo e($product->category->name); ?></p>
        <?php endif; ?>

        <p class="text-sm text-gray-600 mb-4 line-clamp-2"><?php echo e($product->description); ?></p>

        <div class="flex justify-between items-center mb-4">
            <span class="text-2xl font-bold text-yellow-600">$<?php echo e(number_format($product->price, 2)); ?></span>
            <span class="text-sm <?php echo e($product->stock > 0 ? 'text-green-600' : 'text-red-600'); ?> font-semibold">
                <?php echo e($product->stock > 0 ? "Stock: $product->stock" : 'Out of Stock'); ?>

            </span>
        </div>

        <?php if($product->stock > 0): ?>
            <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="flex gap-2 mb-2">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                <input type="number" name="quantity" value="1" min="1" max="<?php echo e($product->stock); ?>" class="w-16 border border-gray-300 rounded px-2 py-2 text-center">
                <button type="submit" class="flex-1 bg-yellow-600 text-white font-semibold py-2 rounded-lg hover:bg-yellow-700 transition-colors">
                    Add to Cart
                </button>
            </form>
        <?php else: ?>
            <button disabled class="w-full bg-gray-400 text-white font-semibold py-2 rounded-lg cursor-not-allowed mb-2">
                Out of Stock
            </button>
        <?php endif; ?>
        
        <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" class="block w-full text-center bg-blue-500 text-white font-semibold py-2 rounded-lg hover:bg-blue-600 transition-colors">
            ✏️ Edit
        </a>
    </div>
</div>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\components\product-card.blade.php ENDPATH**/ ?>