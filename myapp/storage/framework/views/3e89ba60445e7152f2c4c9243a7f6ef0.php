<footer class="text-black border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-7 gap-8 mb-8 text-center">
            <!-- Column 1 -->
            <div>
                <h3 class="font-semibold text-black mb-4">Company</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="<?php echo e(route('about-us')); ?>" class="hover:text-yellow-600 transition">About Us</a></li>
                    <li><a href="<?php echo e(route('careers')); ?>" class="hover:text-yellow-600 transition">Careers</a></li>
                    <li><a href="<?php echo e(route('partner-with-us')); ?>" class="hover:text-yellow-600 transition">Partner with Us</a></li>
                </ul>
            </div>

            <!-- Column 2 -->
            <div>
                <h3 class="font-semibold text-black mb-4">Support</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="<?php echo e(route('help-center')); ?>" class="hover:text-yellow-600 transition">Help Center</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-yellow-600 transition">Contact</a></li>
                    <li><a href="<?php echo e(route('security')); ?>" class="hover:text-yellow-600 transition">Security</a></li>
                </ul>
            </div>

            <!-- Column 3 -->
            <div>
                <h3 class="font-semibold text-black mb-4">Legal</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="<?php echo e(route('terms-conditions')); ?>" class="hover:text-yellow-600 transition">Terms and Conditions</a></li>
                    <li><a href="<?php echo e(route('privacy-policy')); ?>" class="hover:text-yellow-600 transition">Privacy Policy</a></li>
                    <li><a href="<?php echo e(route('cashback-terms')); ?>" class="hover:text-yellow-600 transition">Cashback Terms</a></li>
                </ul>
            </div>

            <!-- Column 4 -->
            <div>
                <h3 class="font-semibold text-black mb-4">Resources</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="<?php echo e(route('subscription.guide')); ?>" class="hover:text-yellow-600 transition">Subscription Guide</a></li>
                    <li><a href="<?php echo e(route('meal-kits.index')); ?>" class="hover:text-yellow-600 transition">Meal Kits</a></li>
                    <li><a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-600 transition">Dashboard</a></li>
                </ul>
            </div>

            <!-- Column 5 -->
            <div>
                <h3 class="font-semibold text-black mb-4">Account</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="<?php echo e(route('profile.edit')); ?>" class="hover:text-yellow-600 transition">Profile</a></li>
                    <li><a href="<?php echo e(route('orders.my')); ?>" class="hover:text-yellow-600 transition">My Orders</a></li>
                    <li><a href="<?php echo e(route('subscriptions.index')); ?>" class="hover:text-yellow-600 transition">Subscriptions</a></li>
                </ul>
            </div>

            <!-- Column 6 -->
            <div>
                <h3 class="font-semibold text-black mb-4">Shopping</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="<?php echo e(route('meal-kits.index')); ?>" class="hover:text-yellow-600 transition">Browse Meals</a></li>
                    <li><a href="<?php echo e(route('cart.index')); ?>" class="hover:text-yellow-600 transition">Shopping Cart</a></li>
                    <li><a href="<?php echo e(route('checkout.checkout')); ?>" class="hover:text-yellow-600 transition">Checkout</a></li>
                </ul>
            </div>

            <!-- Column 7 -->
            <div>
                <h3 class="font-semibold text-black mb-4">Info</h3>
                <ul class="space-y-2 text-sm text-gray-700">
                    <li><a href="<?php echo e(route('dashboard')); ?>" class="hover:text-yellow-600 transition">Pricing</a></li>
                    <li><a href="<?php echo e(route('help-center')); ?>" class="hover:text-yellow-600 transition">FAQ</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-yellow-600 transition">Get Support</a></li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 pt-8 text-center">
            <p class="text-gray-600 text-sm mb-4">
                &copy; 2025 GabbiToT. All rights reserved.
            </p>
            <div class="flex space-x-4 justify-center">
                <a href="<?php echo e(route('privacy-policy')); ?>" class="text-gray-600 hover:text-yellow-600 text-sm transition">Privacy</a>
                <span class="text-gray-400">|</span>
                <a href="<?php echo e(route('terms-conditions')); ?>" class="text-gray-600 hover:text-yellow-600 text-sm transition">Terms</a>
                <span class="text-gray-400">|</span>
                <a href="<?php echo e(route('security')); ?>" class="text-gray-600 hover:text-yellow-600 text-sm transition">Security</a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\components\footer.blade.php ENDPATH**/ ?>