<?php $__env->startSection('title', 'My Badges — E-Blood'); ?>
<?php $__env->startSection('page-title', 'My Badges'); ?>
<?php $__env->startSection('page-subtitle', 'Your donation achievements'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-5 card flex items-center gap-4">
    <div class="w-14 h-14 bg-red-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

    </div>
    <div>
        <h2 class="font-bold text-gray-800"><?php echo e($user->name); ?></h2>
        <p class="text-sm text-gray-500">Total Donations: <span class="font-semibold text-red-600"><?php echo e($user->donationCount()); ?></span></p>
        <p class="text-xs text-gray-400 mt-0.5"><?php echo e($user->eligibilityMessage()); ?></p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
    <?php $__currentLoopData = $badges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $isEarned = in_array($badge->id, $earned); ?>
    <div class="card text-center transition-all <?php echo e($isEarned ? 'border-2 border-yellow-300 shadow-md' : 'opacity-60 grayscale'); ?>">
        <div class="text-5xl mb-3 <?php echo e($isEarned ? '' : 'filter grayscale'); ?>"><?php echo e($badge->icon); ?></div>
        <h3 class="font-bold text-gray-800 mb-1"><?php echo e($badge->name); ?></h3>
        <p class="text-xs text-gray-500 mb-3"><?php echo e($badge->description); ?></p>
        <div class="text-xs font-semibold <?php echo e($isEarned ? 'text-green-600' : 'text-gray-400'); ?>">
            <?php if($isEarned): ?>
                ✅ Earned!
            <?php else: ?>
                🔒 <?php echo e($badge->threshold); ?> donation(s) needed
            <?php endif; ?>
        </div>
        <?php if($isEarned): ?>
        <div class="mt-2 text-xs text-yellow-600 font-medium">
            🏆 Achievement Unlocked
        </div>
        <?php else: ?>
        <div class="mt-3">
            <?php $count = $user->donationCount(); $pct = min(100, round(($count / $badge->threshold) * 100)); ?>
            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-red-400 rounded-full" style="width: <?php echo e($pct); ?>%"></div>
            </div>
            <p class="text-xs text-gray-400 mt-1"><?php echo e($count); ?>/<?php echo e($badge->threshold); ?></p>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="mt-6 card">
    <h3 class="font-bold text-gray-800 mb-4">How to Earn Badges</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600">
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
            <span class="text-2xl">🩸</span>
            <div><div class="font-medium">First Donation</div><div class="text-xs text-gray-400">1 donation</div></div>
        </div>
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
            <span class="text-2xl">🥉</span>
            <div><div class="font-medium">Bronze Donor</div><div class="text-xs text-gray-400">3 donations</div></div>
        </div>
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
            <span class="text-2xl">🥈</span>
            <div><div class="font-medium">Silver Donor</div><div class="text-xs text-gray-400">5 donations</div></div>
        </div>
        <div class="flex items-center gap-3 bg-gray-50 rounded-xl p-3">
            <span class="text-2xl">🥇</span>
            <div><div class="font-medium">Gold Donor</div><div class="text-xs text-gray-400">10 donations</div></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/user/badges.blade.php ENDPATH**/ ?>