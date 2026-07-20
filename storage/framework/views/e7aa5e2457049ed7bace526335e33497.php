<?php $__env->startSection('title', 'User Directory — Admin'); ?>
<?php $__env->startSection('page-title', 'User Management'); ?>

<?php $__env->startSection('content'); ?>

<div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 mb-8">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[250px]">
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Search Directory</label>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                       class="w-full bg-gray-50 border-none rounded-2xl py-3 pl-12 pr-4 focus:ring-2 focus:ring-red-500 transition" 
                       placeholder="Name, email, or phone...">
            </div>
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
            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Account Status</label>
            <select name="status" class="bg-gray-50 border-none rounded-2xl py-3 px-4 focus:ring-2 focus:ring-red-500 transition w-40">
                <option value="">All Status</option>
                <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Active Only</option>
                <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Inactive Only</option>
            </select>
        </div>
        <button type="submit" class="bg-gray-900 text-white px-8 py-3 rounded-2xl font-black hover:bg-black transition shadow-lg">
            Apply Filters
        </button>
        <a href="<?php echo e(route('admin.users')); ?>" class="text-xs font-bold text-gray-400 hover:text-red-600 transition mb-3">Reset</a>
    </form>
</div>


<div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100 text-[10px] font-black text-gray-400 uppercase tracking-widest text-left">
                    <th class="px-8 py-5">User Profile</th>
                    <th class="px-8 py-5">Contact & Location</th>
                    <th class="px-8 py-5">Blood / Stats</th>
                    <th class="px-8 py-5">Verification</th>
                    <th class="px-8 py-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="group hover:bg-gray-50/80 transition-colors">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center text-white font-black shadow-lg shadow-red-500/20">
                                <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-800"><?php echo e($user->name); ?></p>
                                <p class="text-[10px] text-gray-400 uppercase tracking-tighter">Joined <?php echo e($user->created_at->format('d M Y')); ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-sm font-bold text-gray-700"><?php echo e($user->email); ?></div>
                        <div class="text-[10px] text-gray-400"><?php echo e($user->phone); ?> · <?php echo e($user->city); ?></div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-8 bg-red-50 text-red-600 rounded-xl flex items-center justify-center font-black text-xs"><?php echo e($user->blood_group); ?></span>
                            <div class="text-[10px] font-black text-gray-400 uppercase">
                                <i class="fa-solid fa-heart-pulse mr-1"></i> <?php echo e($user->donations_count); ?>

                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <?php if($user->is_verified): ?>
                            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-1 w-fit">
                                <i class="fa-solid fa-circle-check"></i> Verified
                            </span>
                        <?php else: ?>
                            <span class="bg-amber-50 text-amber-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-1 w-fit">
                                <i class="fa-solid fa-clock"></i> Pending
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center justify-end gap-2">
                            <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>" class="p-2 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-900 hover:text-white transition shadow-sm" title="Edit User">
                                <i class="fa-solid fa-user-pen"></i>
                            </a>
                            <form method="POST" action="<?php echo e(route('admin.users.verify', $user->id)); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                <button type="submit" class="p-2 rounded-xl <?php echo e($user->is_verified ? 'bg-gray-100 text-gray-400' : 'bg-blue-100 text-blue-600'); ?> hover:scale-110 transition shadow-sm" title="Toggle Verification">
                                    <i class="fa-solid fa-user-shield"></i>
                                </button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.users.toggle', $user->id)); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                <button type="submit" class="p-2 rounded-xl <?php echo e($user->is_active ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'); ?> hover:scale-110 transition shadow-sm" title="Toggle Active Status">
                                    <i class="fa-solid fa-power-off"></i>
                                </button>
                            </form>
                            <form method="POST" action="<?php echo e(route('admin.users.delete', $user->id)); ?>" onsubmit="return confirm('Delete user?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="p-2 bg-red-50 text-red-400 rounded-xl hover:bg-red-600 hover:text-white transition shadow-sm" title="Delete User">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="px-8 py-20 text-center">
                        <div class="text-4xl mb-4 opacity-20">👥</div>
                        <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">No users found in directory.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-8"><?php echo e($users->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/admin/users.blade.php ENDPATH**/ ?>