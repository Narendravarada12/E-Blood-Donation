<?php $__env->startSection('title', 'Donation History — Admin'); ?>
<?php $__env->startSection('page-title', 'Donations Tracker'); ?>

<?php $__env->startSection('content'); ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="card bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Platform Totals</div>
        <div class="text-3xl font-black text-gray-800"><?php echo e($donations->total()); ?></div>
        <p class="text-[10px] text-green-600 font-bold uppercase mt-1">Life-Saving Donations</p>
    </div>
    <div class="card bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Lives Impacted</div>
        <div class="text-3xl font-black text-red-600"><?php echo e($donations->total() * 3); ?></div>
        <p class="text-[10px] text-gray-400 font-bold uppercase mt-1">Based on medical standards</p>
    </div>
    <div class="card bg-gray-900 p-8 rounded-[2.5rem] shadow-xl text-white">
        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Community Trust</div>
        <div class="text-3xl font-black text-white">100%</div>
        <p class="text-[10px] text-red-400 font-bold uppercase mt-1">Verified Donor Network</p>
    </div>
</div>


<div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest text-left">
                    <th class="px-8 py-5">Lifesaver (Donor)</th>
                    <th class="px-8 py-5">Impact (Recipient)</th>
                    <th class="px-8 py-5">Units & Date</th>
                    <th class="px-8 py-5">Audit Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php $__empty_1 = true; $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $don): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-gray-50/80 transition-colors">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-gray-900 rounded-2xl flex items-center justify-center text-white font-black shadow-lg">
                                <?php echo e(strtoupper(substr($don->user->name ?? 'U', 0, 1))); ?>

                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-800"><?php echo e($don->user->name ?? 'Unknown'); ?></p>
                                <p class="text-[10px] text-gray-400 uppercase tracking-widest"><?php echo e($don->user->email ?? 'N/A'); ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <?php if($don->bloodRequest): ?>
                            <div class="text-sm font-bold text-gray-700">Patient: <?php echo e($don->bloodRequest->patient_name); ?></div>
                            <div class="text-[10px] text-gray-400 uppercase tracking-widest"><?php echo e($don->bloodRequest->hospital_name); ?></div>
                        <?php else: ?>
                            <div class="text-sm font-bold text-purple-600">Blood Vault Deposit</div>
                            <div class="text-[10px] text-gray-400 uppercase tracking-widest">Community Bank Pool</div>
                        <?php endif; ?>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-8 bg-red-50 text-red-600 rounded-xl flex items-center justify-center font-black text-xs"><?php echo e($don->units); ?> Unit</span>
                            <div class="text-[10px] font-black text-gray-400 uppercase">
                                <i class="fa-solid fa-calendar-days mr-1"></i> <?php echo e($don->donated_at->format('d M Y')); ?>

                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                            <span class="text-[10px] font-black text-gray-700 uppercase tracking-widest">Transaction Verified</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="px-8 py-20 text-center">
                        <div class="text-4xl mb-4 opacity-20">📜</div>
                        <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No donation records found.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8"><?php echo e($donations->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/admin/donations.blade.php ENDPATH**/ ?>