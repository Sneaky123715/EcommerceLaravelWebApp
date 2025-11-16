<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            <?php echo e(__('Cancel Subscriptions')); ?>

        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            <?php echo e(__('If you are a member with active subscriptions, please cancel them before deleting your account.')); ?>

        </p>
    </header>

    <?php if($subscriptions && $subscriptions->count() > 0): ?>
        <div class="space-y-4">
            <?php $__currentLoopData = $subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subscription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-900 dark:text-gray-100">
                                <?php echo e($subscription->name ?? 'Subscription'); ?>

                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Status: <span class="font-semibold"><?php echo e(ucfirst($subscription->stripe_status)); ?></span>
                            </p>
                        </div>
                        <?php if($subscription->stripe_status === 'active'): ?>
                            <form method="post" action="<?php echo e(route('subscriptions.cancel', $subscription->id)); ?>" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('post'); ?>
                                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition text-sm">
                                    <?php echo e(__('Cancel Subscription')); ?>

                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            <?php echo e(__('You have no active subscriptions.')); ?>

        </p>
    <?php endif; ?>
</section>
<?php /**PATH C:\EcommerceLaravelWebAppMenor\myapp\resources\views\profile\partials\cancel-subscriptions-form.blade.php ENDPATH**/ ?>