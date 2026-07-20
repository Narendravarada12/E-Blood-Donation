<?php $__env->startSection('title', 'Blood Requests — E-Blood'); ?>
<?php $__env->startSection('page-title', 'Blood Requests'); ?>
<?php $__env->startSection('page-subtitle', 'Browse and respond to active donation requests'); ?>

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
            <label class="block text-xs font-medium text-gray-600 mb-1">Urgency</label>
            <select name="urgency" class="input w-36">
                <option value="">All Levels</option>
                <?php $__currentLoopData = $urgencyLevels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($u); ?>" <?php echo e(request('urgency') == $u ? 'selected' : ''); ?>><?php echo e(ucfirst($u)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">City</label>
            <input type="text" name="city" value="<?php echo e(request('city')); ?>" class="input w-40" placeholder="Search city...">
        </div>
        <button type="submit" class="btn-primary">🔍 Filter</button>
        <a href="<?php echo e(route('user.requests')); ?>" class="btn-secondary">Reset</a>
        <div class="ml-auto">
            <a href="<?php echo e(route('user.requests.create')); ?>" class="btn-primary">➕ New Request</a>
        </div>
    </form>
</div>


<?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="card mb-4 hover:shadow-md transition-shadow border-l-4
        <?php echo e($req->isBoosted() ? 'ring-2 ring-yellow-400 bg-yellow-50/30' : ''); ?>

        <?php echo e($req->urgency_level === 'critical' ? 'border-red-500' : ($req->urgency_level === 'urgent' ? 'border-orange-400' : 'border-green-400')); ?>">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center font-bold text-white text-sm flex-shrink-0
                <?php echo e($req->urgency_level === 'critical' ? 'bg-red-600' : ($req->urgency_level === 'urgent' ? 'bg-orange-500' : 'bg-green-500')); ?>">
                <?php echo e($req->blood_group); ?>

            </div>
            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <h3 class="text-base font-bold text-gray-800"><?php echo e($req->patient_name); ?></h3>
                    <?php if($req->isBoosted()): ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-yellow-400 text-white shadow-sm">
                            <i class="fa-solid fa-bolt mr-1"></i> BOOSTED
                        </span>
                    <?php endif; ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                        <?php echo e($req->urgency_level === 'critical' ? 'bg-red-100 text-red-700 border border-red-200' : ($req->urgency_level === 'urgent' ? 'bg-orange-100 text-orange-700 border border-orange-200' : 'bg-green-100 text-green-700 border border-green-200')); ?>">
                        <?php echo e($req->urgency_level === 'critical' ? '🚨' : ($req->urgency_level === 'urgent' ? '⚠️' : '✅')); ?>

                        <?php echo e(ucfirst($req->urgency_level)); ?>

                    </span>
                    <span class="text-xs text-gray-400"><?php echo e($req->created_at->diffForHumans()); ?></span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs text-gray-500 mt-2">
                    <div><span class="font-medium text-gray-700">🏥 Hospital:</span> <?php echo e($req->hospital_name); ?></div>
                    <div><span class="font-medium text-gray-700">📍 Location:</span> <?php echo e($req->city); ?>, <?php echo e($req->state); ?></div>
                    <div><span class="font-medium text-gray-700">🩸 Units:</span> <?php echo e($req->units_required); ?> required</div>
                    <div><span class="font-medium text-gray-700">📞 Contact:</span> <?php echo e($req->contact_number); ?></div>
                </div>
                <?php if($req->notes): ?>
                    <p class="text-xs text-gray-400 mt-2 italic"><?php echo e(Str::limit($req->notes, 120)); ?></p>
                <?php endif; ?>
            </div>
            <div class="flex flex-col gap-2 flex-shrink-0">
                <a href="<?php echo e(route('user.requests.show', $req->id)); ?>" class="btn-primary text-xs px-4 py-2 text-center">View Details</a>
                
                <?php if($req->user_id === auth()->id() && !$req->isBoosted()): ?>
                    <a href="<?php echo e(route('user.requests.boost', $req->id)); ?>" class="inline-flex items-center justify-center gap-1 bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-1.5 px-3 rounded-xl text-[10px] transition shadow-sm">
                        <i class="fa-solid fa-bolt"></i> Boost Request
                    </a>
                <?php endif; ?>

                <?php if($req->blood_group === auth()->user()->blood_group && auth()->user()->isEligibleToDonate()): ?>
                    <a href="<?php echo e(route('user.requests.show', $req->id)); ?>" class="text-xs text-center text-red-600 hover:underline">Donate →</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="card text-center py-12">
        <div class="text-5xl mb-3">🩸</div>
        <h3 class="text-lg font-semibold text-gray-700">No blood requests found</h3>
        <p class="text-gray-400 text-sm mt-1">Try adjusting your filters or check back later.</p>
        <a href="<?php echo e(route('user.requests.create')); ?>" class="btn-primary mt-4 inline-flex">➕ Submit a Request</a>
    </div>
<?php endif; ?>


<div class="mt-4"><?php echo e($requests->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/laxmi/Desktop/eblood/resources/views/user/requests/index.blade.php ENDPATH**/ ?>