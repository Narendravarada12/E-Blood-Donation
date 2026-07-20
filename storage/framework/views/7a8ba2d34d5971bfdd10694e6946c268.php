<?php $__env->startSection('title', 'Dashboard — E-Blood'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('page-subtitle', 'Welcome back, ' . auth()->user()->name); ?>

<?php $__env->startSection('content'); ?>

<div class="relative overflow-hidden rounded-3xl mb-8 bg-gradient-to-r from-red-600 to-red-800 text-white p-8 shadow-lg">
    <div class="relative z-10">
        <div class="flex items-center gap-3 mb-2">
            <h1 class="text-3xl font-bold">Hello, <?php echo e(explode(' ', auth()->user()->name)[0]); ?>! 👋</h1>
            <?php if(auth()->user()->is_verified): ?>
                <span class="bg-blue-500/40 backdrop-blur-md text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-white/20 flex items-center gap-1">
                    <i class="fa-solid fa-circle-check"></i> Verified Donor
                </span>
            <?php else: ?>
                <span class="bg-amber-500/40 backdrop-blur-md text-white px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest border border-white/20 flex items-center gap-1">
                    <i class="fa-solid fa-clock"></i> Verification Pending
                </span>
            <?php endif; ?>
        </div>
        <p class="text-red-100 mb-6 max-w-md">Your contribution matters. Every drop you donate or every request you share helps save a life today.</p>
        
        <div class="flex flex-wrap gap-4">
            <a href="<?php echo e(route('user.requests.create')); ?>" class="bg-white text-red-600 px-6 py-3 rounded-2xl font-bold hover:bg-red-50 transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Request Blood
            </a>
            <?php if(!auth()->user()->isPremium()): ?>
                <a href="<?php echo e(route('user.premium')); ?>" class="bg-red-500/30 backdrop-blur-md border border-white/20 text-white px-6 py-3 rounded-2xl font-bold hover:bg-red-500/50 transition flex items-center gap-2">
                    <i class="fa-solid fa-crown text-yellow-300"></i> Upgrade to Premium
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 bg-black/10 rounded-full blur-2xl"></div>
    <div class="absolute right-12 top-1/2 -translate-y-1/2 hidden md:block opacity-20">
        <i class="fa-solid fa-heart-pulse text-[12rem]"></i>
    </div>
</div>


<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 text-xl group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-hand-holding-heart"></i>
            </div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Donations</span>
        </div>
        <div class="text-3xl font-black text-gray-800"><?php echo e($stats['total_donations']); ?></div>
        <div class="text-xs text-gray-400 mt-1">Total lives impacted</div>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 text-xl group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Active</span>
        </div>
        <div class="text-3xl font-black text-gray-800"><?php echo e($stats['active_requests']); ?></div>
        <div class="text-xs text-gray-400 mt-1">Urgent requests near you</div>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-xl group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">My Posts</span>
        </div>
        <div class="text-3xl font-black text-gray-800"><?php echo e($stats['my_requests']); ?></div>
        <div class="text-xs text-gray-400 mt-1">Total requests shared</div>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition group">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 <?php echo e($stats['is_eligible'] ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600'); ?> rounded-2xl flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                <i class="fa-solid <?php echo e($stats['is_eligible'] ? 'fa-circle-check' : 'fa-clock'); ?>"></i>
            </div>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Eligibility</span>
        </div>
        <div class="text-lg font-black <?php echo e($stats['is_eligible'] ? 'text-green-600' : 'text-yellow-600'); ?>">
            <?php echo e($stats['is_eligible'] ? 'Ready to Donate' : 'Waiting Period'); ?>

        </div>
        <div class="text-xs text-gray-400 mt-1"><?php echo e($stats['eligibility_msg']); ?></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="lg:col-span-2 bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-xl font-black text-gray-800">🆘 Emergency Requests</h2>
                <p class="text-xs text-gray-400 mt-1">People in your region need help immediately.</p>
            </div>
            <a href="<?php echo e(route('user.requests')); ?>" class="text-sm font-bold text-red-600 hover:text-red-700 flex items-center gap-1">
                Explore All <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $activeRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="group relative bg-gray-50/50 rounded-2xl p-5 border border-transparent hover:border-red-100 hover:bg-white hover:shadow-lg hover:shadow-red-500/5 transition-all duration-300 <?php echo e($req->isBoosted() ? 'ring-2 ring-yellow-400/30' : ''); ?>">
                    <?php if($req->isBoosted()): ?>
                        <div class="absolute -top-3 left-6 px-3 py-1 bg-yellow-400 text-white text-[10px] font-black rounded-full shadow-sm flex items-center gap-1">
                            <i class="fa-solid fa-bolt"></i> BOOSTED
                        </div>
                    <?php endif; ?>
                    
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 rounded-2xl flex flex-col items-center justify-center flex-shrink-0 shadow-sm
                            <?php echo e($req->urgency_level === 'critical' ? 'bg-red-600 text-white' : ($req->urgency_level === 'urgent' ? 'bg-orange-500 text-white' : 'bg-green-500 text-white')); ?>">
                            <span class="text-lg font-black leading-none"><?php echo e($req->blood_group); ?></span>
                            <span class="text-[8px] font-bold mt-1 uppercase tracking-tighter">Group</span>
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <h3 class="text-base font-bold text-gray-800 truncate"><?php echo e($req->patient_name); ?></h3>
                                <span class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wider
                                    <?php echo e($req->urgency_level === 'critical' ? 'bg-red-100 text-red-700' : ($req->urgency_level === 'urgent' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700')); ?>">
                                    <?php echo e($req->urgency_level); ?>

                                </span>
                            </div>
                            <div class="flex items-center gap-3 text-[11px] text-gray-500">
                                <span><i class="fa-solid fa-hospital-user mr-1 text-gray-300"></i> <?php echo e(Str::limit($req->hospital_name, 25)); ?></span>
                                <span class="hidden md:inline">•</span>
                                <span><i class="fa-solid fa-location-dot mr-1 text-gray-300"></i> <?php echo e($req->city); ?></span>
                            </div>
                        </div>

                        <div class="flex-shrink-0">
                            <?php if($req->blood_group === auth()->user()->blood_group && auth()->user()->isEligibleToDonate()): ?>
                                <a href="<?php echo e(route('user.requests.show', $req->id)); ?>" class="bg-red-600 text-white px-5 py-2 rounded-xl text-xs font-bold hover:bg-red-700 shadow-sm hover:shadow-red-500/20 transition">
                                    Donate Now
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('user.requests.show', $req->id)); ?>" class="bg-gray-200 text-gray-700 px-5 py-2 rounded-xl text-xs font-bold hover:bg-gray-300 transition">
                                    View
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="py-12 text-center text-gray-400 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-100">
                    <div class="text-5xl mb-4 opacity-20">❤️</div>
                    <p class="font-bold">No emergency requests found</p>
                    <p class="text-xs mt-1">The system is currently quiet. Check back later!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="space-y-8">
        
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="h-20 bg-gradient-to-r from-red-600 to-orange-500 relative">
                <?php if(auth()->user()->isPremium()): ?>
                    <div class="absolute top-3 right-3 bg-white/20 backdrop-blur-md px-2 py-1 rounded-lg border border-white/30 flex items-center gap-1">
                        <i class="fa-solid fa-crown text-yellow-400 text-[10px]"></i>
                        <span class="text-[8px] font-black text-white uppercase tracking-widest">Premium</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="px-6 pb-6 text-center -mt-10">
                <div class="w-20 h-20 bg-white p-1.5 rounded-3xl mx-auto shadow-md mb-3">
                    <div class="w-full h-full bg-red-600 rounded-2xl flex items-center justify-center text-white text-2xl font-black">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </div>
                </div>
                <h3 class="text-lg font-black text-gray-800"><?php echo e(auth()->user()->name); ?></h3>
                <p class="text-xs text-gray-500 mb-6 flex items-center justify-center gap-1">
                    <i class="fa-solid fa-location-dot text-red-400"></i> <?php echo e(auth()->user()->city); ?>, <?php echo e(auth()->user()->state); ?>

                </p>

                <div class="grid grid-cols-2 gap-3 mb-6">
                    <div class="bg-gray-50 rounded-2xl p-3 border border-gray-100">
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Blood Type</div>
                        <div class="text-xl font-black text-red-600"><?php echo e(auth()->user()->blood_group); ?></div>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-3 border border-gray-100">
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">Donations</div>
                        <div class="text-xl font-black text-gray-800"><?php echo e($stats['total_donations']); ?></div>
                    </div>
                </div>
                
                <a href="<?php echo e(route('user.profile')); ?>" class="text-xs font-bold text-gray-400 hover:text-red-600 transition uppercase tracking-widest">
                    Edit Profile Details <i class="fa-solid fa-chevron-right ml-1"></i>
                </a>
            </div>
        </div>

        
        <?php if(!auth()->user()->isPremium()): ?>
            <div class="bg-gray-900 rounded-3xl p-6 relative overflow-hidden text-white shadow-xl shadow-gray-200">
                <div class="relative z-10">
                    <h4 class="font-black text-lg mb-2">Save More Lives</h4>
                    <p class="text-xs text-gray-400 mb-6">Join Premium for priority matching and free emergency boosts.</p>
                    <a href="<?php echo e(route('user.premium')); ?>" class="block text-center bg-yellow-400 text-gray-900 py-3 rounded-2xl font-black text-xs hover:bg-yellow-300 transition">
                        UPGRADE NOW
                    </a>
                </div>
                <div class="absolute top-0 right-0 -mr-6 -mt-6 opacity-10">
                    <i class="fa-solid fa-crown text-8xl"></i>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <h3 class="text-sm font-black text-gray-800 mb-6 flex items-center gap-2">
                <span class="w-1.5 h-4 bg-red-600 rounded-full"></span> Shortcuts
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="<?php echo e(route('user.donors')); ?>" class="group bg-gray-50 p-4 rounded-2xl border border-transparent hover:border-blue-100 hover:bg-blue-50/30 transition-all text-center">
                    <div class="text-blue-500 mb-2 group-hover:scale-110 transition-transform"><i class="fa-solid fa-users text-lg"></i></div>
                    <span class="text-[10px] font-black text-gray-600 uppercase tracking-tighter">Find Donors</span>
                </a>
                <a href="<?php echo e(route('user.badges')); ?>" class="group bg-gray-50 p-4 rounded-2xl border border-transparent hover:border-yellow-100 hover:bg-yellow-50/30 transition-all text-center">
                    <div class="text-yellow-500 mb-2 group-hover:scale-110 transition-transform"><i class="fa-solid fa-trophy text-lg"></i></div>
                    <span class="text-[10px] font-black text-gray-600 uppercase tracking-tighter">My Badges</span>
                </a>
                <a href="<?php echo e(route('user.donations')); ?>" class="group bg-gray-50 p-4 rounded-2xl border border-transparent hover:border-red-100 hover:bg-red-50/30 transition-all text-center">
                    <div class="text-red-500 mb-2 group-hover:scale-110 transition-transform"><i class="fa-solid fa-heart-pulse text-lg"></i></div>
                    <span class="text-[10px] font-black text-gray-600 uppercase tracking-tighter">Donation Hist.</span>
                </a>
                <a href="<?php echo e(route('user.premium')); ?>" class="group bg-gray-900 p-4 rounded-2xl transition-all text-center">
                    <div class="text-yellow-400 mb-2 group-hover:scale-110 transition-transform"><i class="fa-solid fa-crown text-lg"></i></div>
                    <span class="text-[10px] font-black text-white uppercase tracking-tighter">Premium</span>
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/user/dashboard.blade.php ENDPATH**/ ?>