<?php $__env->startSection('title', 'My Identity — E-Blood'); ?>
<?php $__env->startSection('page-title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto space-y-8">
    
    <div class="bg-white rounded-[3rem] p-8 shadow-sm border border-gray-100 overflow-hidden relative">
        <div class="absolute top-0 right-0 w-64 h-64 bg-red-50 rounded-full -mr-20 -mt-20 opacity-50 blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
            <div class="relative">
                <div class="w-32 h-32 bg-red-600 rounded-[2.5rem] flex items-center justify-center text-white text-4xl font-black shadow-2xl shadow-red-500/30">
                    <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-xl">🩸</span>
                </div>
            </div>
            
            <div class="text-center md:text-left flex-1">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 mb-2">
                    <h2 class="text-3xl font-black text-gray-900"><?php echo e($user->name); ?></h2>
                    <?php if($user->is_verified): ?>
                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-1">
                            <i class="fa-solid fa-circle-check"></i> Verified Donor
                        </span>
                    <?php endif; ?>
                    <?php if($user->is_premium): ?>
                        <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-1">
                            <i class="fa-solid fa-crown"></i> Premium
                        </span>
                    <?php endif; ?>
                </div>
                <p class="text-gray-500 font-medium mb-4"><?php echo e($user->email); ?> · Member since <?php echo e($user->created_at->format('M Y')); ?></p>
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    <div class="bg-gray-50 px-4 py-2 rounded-2xl border border-gray-100">
                        <span class="text-[10px] font-black text-gray-400 uppercase block tracking-widest">Blood Group</span>
                        <span class="font-bold text-red-600"><?php echo e($user->blood_group); ?></span>
                    </div>
                    <div class="bg-gray-50 px-4 py-2 rounded-2xl border border-gray-100">
                        <span class="text-[10px] font-black text-gray-400 uppercase block tracking-widest">Location</span>
                        <span class="font-bold text-gray-700"><?php echo e($user->city); ?>, <?php echo e($user->state); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm text-center">
            <div class="text-sm font-black text-gray-400 uppercase tracking-widest mb-2">Total Donations</div>
            <div class="text-4xl font-black text-gray-900"><?php echo e($user->donations()->count()); ?></div>
        </div>
        <div class="bg-red-600 p-8 rounded-[2.5rem] shadow-xl shadow-red-500/20 text-center text-white">
            <div class="text-sm font-black text-red-200 uppercase tracking-widest mb-2">Lives Saved</div>
            <div class="text-4xl font-black"><?php echo e($user->donations()->count() * 3); ?></div>
        </div>
        <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm text-center">
            <div class="text-sm font-black text-gray-400 uppercase tracking-widest mb-2">Vault Credits</div>
            <div class="text-4xl font-black text-gray-900"><?php echo e($user->blood_credits); ?></div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-white rounded-[3rem] p-8 border border-gray-100 shadow-sm">
            <h3 class="text-xl font-black text-gray-800 mb-8 uppercase tracking-widest flex items-center gap-2">
                <i class="fa-solid fa-medal text-yellow-500"></i> My Achievements
            </h3>
            <div class="grid grid-cols-3 gap-4">
                <?php $__empty_1 = true; $__currentLoopData = $user->badges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="text-center group">
                        <div class="w-16 h-16 mx-auto bg-gray-50 rounded-2xl flex items-center justify-center text-3xl mb-2 group-hover:scale-110 transition-transform">
                            <?php echo e($badge->icon); ?>

                        </div>
                        <p class="text-[10px] font-black text-gray-700 uppercase"><?php echo e($badge->name); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-3 py-10 text-center bg-gray-50 rounded-3xl border-2 border-dashed border-gray-100">
                        <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">No badges earned yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white rounded-[3rem] p-8 border border-gray-100 shadow-sm">
            <h3 class="text-xl font-black text-gray-800 mb-8 uppercase tracking-widest flex items-center gap-2">
                <i class="fa-solid fa-user-pen text-red-500"></i> Update Details
            </h3>
            <form action="<?php echo e(route('user.profile.update')); ?>" method="POST" class="space-y-6">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Full Name</label>
                        <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> ring-2 ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] font-bold mt-1 uppercase"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Phone Number</label>
                        <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> ring-2 ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] font-bold mt-1 uppercase"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Blood Group</label>
                        <select name="blood_group" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition <?php $__errorArgs = ['blood_group'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> ring-2 ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                            <?php $__currentLoopData = $bloodGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($bg); ?>" <?php echo e(old('blood_group', $user->blood_group) == $bg ? 'selected' : ''); ?>><?php echo e($bg); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['blood_group'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] font-bold mt-1 uppercase"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Age</label>
                        <input type="number" name="age" value="<?php echo e(old('age', $user->age)); ?>" min="18" max="65" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition <?php $__errorArgs = ['age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> ring-2 ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] font-bold mt-1 uppercase"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">City</label>
                        <input type="text" name="city" value="<?php echo e(old('city', $user->city)); ?>" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> ring-2 ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] font-bold mt-1 uppercase"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">State</label>
                        <input type="text" name="state" value="<?php echo e(old('state', $user->state)); ?>" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> ring-2 ring-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] font-bold mt-1 uppercase"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                        <input type="checkbox" name="is_available" value="1" <?php echo e(old('is_available', $user->is_available) ? 'checked' : ''); ?> 
                               id="is_available" class="w-5 h-5 text-red-600 rounded focus:ring-red-500">
                        <label for="is_available" class="text-sm font-bold text-gray-700">Available to Donate</label>
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-100">
                    <h4 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6">Change Password (Optional)</h4>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Current Password</label>
                            <input type="password" name="current_password" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition">
                            <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] font-bold mt-1 uppercase"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">New Password</label>
                                <input type="password" name="new_password" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition">
                                <?php $__errorArgs = ['new_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] font-bold mt-1 uppercase"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Confirm New Password</label>
                                <input type="password" name="new_password_confirmation" class="w-full bg-gray-50 border-none rounded-2xl p-4 focus:ring-2 focus:ring-red-500 transition">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-black hover:bg-black transition-all shadow-xl">
                    Save Changes
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/user/profile.blade.php ENDPATH**/ ?>