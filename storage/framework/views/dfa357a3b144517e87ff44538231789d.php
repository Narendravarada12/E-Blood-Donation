<?php $__env->startSection('title', 'Edit User — Admin'); ?>
<?php $__env->startSection('page-title', 'Edit User Profile'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-[3rem] p-10 shadow-sm border border-gray-100 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-red-50 rounded-full -mr-20 -mt-20 opacity-50 blur-3xl"></div>
        
        <form action="<?php echo e(route('admin.users.update', $user->id)); ?>" method="POST" class="relative z-10 space-y-8">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div class="flex items-center gap-6 mb-10">
                <div class="w-20 h-20 bg-red-600 rounded-3xl flex items-center justify-center text-white text-3xl font-black shadow-xl shadow-red-500/20">
                    <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                </div>
                <div>
                    <h2 class="text-2xl font-black text-gray-900"><?php echo e($user->name); ?></h2>
                    <p class="text-gray-400 font-bold uppercase tracking-widest text-[10px]">User ID: #<?php echo e($user->id); ?></p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Full Name</label>
                        <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required
                               class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-red-500 transition font-bold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Email Address</label>
                        <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required
                               class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-red-500 transition font-bold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Phone Number</label>
                        <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" required
                               class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-red-500 transition font-bold">
                    </div>
                </div>

                
                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Blood Group</label>
                            <select name="blood_group" required
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-red-500 transition font-bold">
                                <?php $__currentLoopData = $bloodGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bg); ?>" <?php echo e(old('blood_group', $user->blood_group) == $bg ? 'selected' : ''); ?>><?php echo e($bg); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Age</label>
                            <input type="number" name="age" value="<?php echo e(old('age', $user->age)); ?>" required min="18"
                                   class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-red-500 transition font-bold">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">City</label>
                        <input type="text" name="city" value="<?php echo e(old('city', $user->city)); ?>" required
                               class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-red-500 transition font-bold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">State</label>
                        <input type="text" name="state" value="<?php echo e(old('state', $user->state)); ?>" required
                               class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-red-500 transition font-bold">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-8">
                <button type="submit" class="flex-1 bg-gray-900 text-white py-4 rounded-2xl font-black hover:bg-black transition shadow-xl shadow-gray-200">
                    Update User Profile
                </button>
                <a href="<?php echo e(route('admin.users')); ?>" class="px-10 py-4 bg-gray-100 text-gray-500 rounded-2xl font-black hover:bg-gray-200 transition text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/laxmi/Desktop/eblood/resources/views/admin/users_edit.blade.php ENDPATH**/ ?>