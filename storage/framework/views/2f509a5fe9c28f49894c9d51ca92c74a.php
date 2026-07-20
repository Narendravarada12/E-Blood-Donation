<?php $__env->startSection('title', 'Blood Requests — Admin'); ?>
<?php $__env->startSection('page-title', 'Manage Requests'); ?>

<?php $__env->startSection('content'); ?>

<div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 mb-8">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Filter Status</label>
            <select name="status" class="bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-red-500 transition w-40">
                <option value="">All Requests</option>
                <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending Approval</option>
                <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>Live/Approved</option>
                <option value="fulfilled" <?php echo e(request('status') == 'fulfilled' ? 'selected' : ''); ?>>Fulfilled</option>
                <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Blood Group</label>
            <select name="blood_group" class="bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-red-500 transition w-32">
                <option value="">All Types</option>
                <?php $__currentLoopData = $bloodGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($bg); ?>" <?php echo e(request('blood_group') == $bg ? 'selected' : ''); ?>><?php echo e($bg); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Urgency</label>
            <select name="urgency" class="bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-red-500 transition w-32">
                <option value="">All Levels</option>
                <option value="normal" <?php echo e(request('urgency') == 'normal' ? 'selected' : ''); ?>>Normal</option>
                <option value="urgent" <?php echo e(request('urgency') == 'urgent' ? 'selected' : ''); ?>>Urgent</option>
                <option value="critical" <?php echo e(request('urgency') == 'critical' ? 'selected' : ''); ?>>Critical</option>
            </select>
        </div>
        <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-2xl font-black hover:bg-red-700 transition shadow-lg shadow-red-500/20">
            Apply Filters
        </button>
        <a href="<?php echo e(route('admin.requests')); ?>" class="text-xs font-bold text-gray-400 hover:text-red-600 transition mb-3">Reset</a>
    </form>
</div>


<div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest text-left">
                    <th class="px-8 py-5">Patient & Requester</th>
                    <th class="px-8 py-5">Hospital & Units</th>
                    <th class="px-8 py-5">Urgency & Priority</th>
                    <th class="px-8 py-5">Current Status</th>
                    <th class="px-8 py-5 text-right">Verification Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-gray-50/80 transition-colors <?php echo e($req->is_boosted ? 'bg-yellow-50/30' : ''); ?>">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-red-50 text-red-600 rounded-xl flex items-center justify-center font-black text-xs">
                                <?php echo e($req->blood_group); ?>

                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-800"><?php echo e($req->patient_name); ?></p>
                                <p class="text-[10px] text-gray-400 uppercase tracking-widest">By <?php echo e($req->user->name); ?> · <?php echo e($req->created_at->diffForHumans()); ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-bold text-gray-700"><?php echo e($req->hospital_name); ?></div>
                        <div class="text-[10px] text-gray-400 uppercase tracking-widest"><?php echo e($req->units_required); ?> Unit(s) Needed</div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-3">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest 
                                <?php echo e($req->urgency_level === 'critical' ? 'bg-red-600 text-white animate-pulse' : ($req->urgency_level === 'urgent' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600')); ?>">
                                <?php echo e($req->urgency_level); ?>

                            </span>
                            <?php if($req->is_boosted): ?>
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded text-[10px] font-black uppercase"><i class="fa-solid fa-bolt"></i> Boosted</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest
                            <?php echo e($req->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : ($req->status === 'approved' ? 'bg-green-100 text-green-700' : ($req->status === 'fulfilled' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700'))); ?>">
                            <?php echo e($req->status); ?>

                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center justify-end gap-3">
                            <?php if($req->status === 'pending'): ?>
                                <form method="POST" action="<?php echo e(route('admin.requests.approve', $req->id)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-xl text-[10px] font-black hover:bg-green-700 transition shadow-sm">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo e(route('admin.requests.reject', $req->id)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <button type="submit" class="bg-red-50 text-red-600 px-4 py-2 rounded-xl text-[10px] font-black hover:bg-red-600 hover:text-white transition shadow-sm">
                                        Reject
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest italic">Decision Finalized</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-8 py-20 text-center">
                        <div class="text-4xl mb-4 opacity-20">🩸</div>
                        <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No blood requests matching filters.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8"><?php echo e($requests->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/admin/requests.blade.php ENDPATH**/ ?>