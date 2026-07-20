<?php $__env->startSection('title', 'Find Donors — E-Blood'); ?>
<?php $__env->startSection('page-title', 'Find Donors'); ?>
<?php $__env->startSection('page-subtitle', 'Search for blood donors near you'); ?>

<?php $__env->startSection('content'); ?>
<div class="card mb-5">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Blood Group</label>
            <select name="blood_group" class="input w-36">
                <option value="">All Groups</option>
                <?php $__currentLoopData = $bloodGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($bg); ?>" <?php echo e(request('blood_group') == $bg ? 'selected' : ''); ?>><?php echo e($bg); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">City</label>
            <input type="text" name="city" value="<?php echo e(request('city')); ?>" class="input w-40" placeholder="e.g. Delhi">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">State</label>
            <input type="text" name="state" value="<?php echo e(request('state')); ?>" class="input w-40" placeholder="e.g. Punjab">
        </div>
        <button type="submit" class="btn-primary">🔍 Search Donors</button>
        <a href="<?php echo e(route('user.donors')); ?>" class="btn-secondary">Reset</a>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php $__empty_1 = true; $__currentLoopData = $donors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card hover:shadow-md transition-shadow">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center text-white text-lg font-bold flex-shrink-0">
                <?php echo e(strtoupper(substr($donor->name, 0, 1))); ?>

            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-bold text-gray-800 truncate flex items-center gap-1">
                    <?php echo e($donor->name); ?>

                    <?php if($donor->isPremium()): ?>
                        <span title="Premium Life Saver" class="text-yellow-500 text-[10px]">
                            <i class="fa-solid fa-crown shadow-sm"></i>
                        </span>
                    <?php endif; ?>
                </h3>
                <p class="text-xs text-gray-500"><?php echo e($donor->city); ?>, <?php echo e($donor->state); ?></p>
            </div>
            <span class="w-12 h-10 bg-red-100 text-red-700 rounded-xl flex items-center justify-center font-bold text-sm flex-shrink-0">
                <?php echo e($donor->blood_group); ?>

            </span>
        </div>
        <div class="grid grid-cols-2 gap-2 text-xs">
            <div class="bg-gray-50 rounded-lg px-3 py-2">
                <div class="text-gray-400">Age</div>
                <div class="font-medium text-gray-700"><?php echo e($donor->age); ?> yrs</div>
            </div>
            <div class="bg-gray-50 rounded-lg px-3 py-2">
                <div class="text-gray-400">Donations</div>
                <div class="font-medium text-gray-700"><?php echo e($donor->donationCount()); ?></div>
            </div>
            <div class="col-span-2 bg-gray-50 rounded-lg px-3 py-2">
                <div class="text-gray-400">Last Donated</div>
                <div class="font-medium text-gray-700"><?php echo e($donor->last_donation_date ? $donor->last_donation_date->format('d M Y') : 'Never'); ?></div>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-gray-50 flex items-center justify-between">
            <?php if($donor->isEligibleToDonate()): ?>
                <span class="text-xs text-green-600 font-medium">✅ Eligible</span>
            <?php else: ?>
                <span class="text-xs text-yellow-600 font-medium">⏳ Not yet</span>
            <?php endif; ?>
            <a href="tel:<?php echo e($donor->phone); ?>" class="text-xs text-red-600 hover:underline font-medium">📞 <?php echo e($donor->phone); ?></a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-span-3 card text-center py-12">
        <div class="text-4xl mb-3">🔍</div>
        <h3 class="text-lg font-semibold text-gray-700">No donors found</h3>
        <p class="text-gray-400 text-sm mt-1">Try a different blood group or location.</p>
    </div>
    <?php endif; ?>
</div>
<div class="mt-5"><?php echo e($donors->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/laxmi/Desktop/eblood/resources/views/user/donors.blade.php ENDPATH**/ ?>