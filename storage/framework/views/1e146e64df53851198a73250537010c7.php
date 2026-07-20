<?php $__env->startSection('title', 'Dashboard — Admin E-Blood'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="card bg-white hover:shadow-lg transition-shadow border-l-4 border-blue-500">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Total Users</span>
            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center"><i class="fa-solid fa-users"></i></div>
        </div>
        <div class="text-3xl font-black text-gray-800"><?php echo e($stats['total_users']); ?></div>
        <p class="text-[10px] text-gray-400 mt-1 uppercase">Platform Growth</p>
    </div>
    <div class="card bg-white hover:shadow-lg transition-shadow border-l-4 border-red-500">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Live Requests</span>
            <div class="w-10 h-10 bg-red-50 text-red-600 rounded-xl flex items-center justify-center"><i class="fa-solid fa-droplet"></i></div>
        </div>
        <div class="text-3xl font-black text-gray-800"><?php echo e($stats['active_requests']); ?></div>
        <p class="text-[10px] text-gray-400 mt-1 uppercase">Phase 1 Activity</p>
    </div>
    <div class="card bg-white hover:shadow-lg transition-shadow border-l-4 border-green-500">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Donations</span>
            <div class="w-10 h-10 bg-green-50 text-green-600 rounded-xl flex items-center justify-center"><i class="fa-solid fa-heart-pulse"></i></div>
        </div>
        <div class="text-3xl font-black text-gray-800"><?php echo e($stats['total_donations']); ?></div>
        <p class="text-[10px] text-gray-400 mt-1 uppercase">Phase 2 Impact</p>
    </div>
    <div class="card bg-white hover:shadow-lg transition-shadow border-l-4 border-purple-500">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-black text-gray-400 uppercase tracking-widest">Vault Credits</span>
            <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center"><i class="fa-solid fa-vault"></i></div>
        </div>
        <div class="text-3xl font-black text-gray-800"><?php echo e($stats['total_credits']); ?></div>
        <p class="text-[10px] text-gray-400 mt-1 uppercase">Phase 3 Reserve</p>
    </div>
</div>


<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <div class="lg:col-span-1 bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
        <h3 class="text-sm font-black text-gray-800 mb-6 uppercase tracking-widest">Phase 1: Blood Demand</h3>
        <canvas id="bloodGroupChart" height="300"></canvas>
    </div>
    <div class="lg:col-span-1 bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
        <h3 class="text-sm font-black text-gray-800 mb-6 uppercase tracking-widest">Phase 2: Donation Trends</h3>
        <canvas id="donationsChart" height="300"></canvas>
    </div>
    <div class="lg:col-span-1 bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100">
        <h3 class="text-sm font-black text-gray-800 mb-6 uppercase tracking-widest">Phase 3: Vault Status</h3>
        <canvas id="vaultChart" height="300"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    
    <div class="card bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-lg font-black text-gray-800 uppercase tracking-widest">User Directory & Security</h3>
            <a href="<?php echo e(route('admin.users')); ?>" class="text-xs font-bold text-red-600 hover:underline">Full Database →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-[10px] text-gray-400 font-black uppercase tracking-widest border-b border-gray-50">
                        <th class="pb-4 text-left">User</th>
                        <th class="pb-4 text-left">Group</th>
                        <th class="pb-4 text-left">Password (Hashed)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="group hover:bg-gray-50 transition-colors">
                        <td class="py-4">
                            <div class="text-sm font-bold text-gray-800"><?php echo e($user->name); ?></div>
                            <div class="text-[10px] text-gray-400"><?php echo e($user->email); ?></div>
                        </td>
                        <td class="py-4">
                            <span class="px-2 py-1 bg-red-100 text-red-600 rounded-lg text-[10px] font-black"><?php echo e($user->blood_group); ?></span>
                        </td>
                        <td class="py-4">
                            <span class="text-xs font-bold text-red-600"><?php echo e($user->password); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="card bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm overflow-hidden mb-8">
        <div class="flex items-center justify-between mb-8">
            <h3 class="text-lg font-black text-gray-800 uppercase tracking-widest flex items-center gap-2">
                <i class="fa-solid fa-user-shield text-amber-500"></i> Pending Verifications
                <span class="bg-amber-100 text-amber-600 px-2 py-0.5 rounded-lg text-[10px]"><?php echo e($stats['pending_verifications']); ?></span>
            </h3>
        </div>
        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $unverifiedUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-4 p-4 bg-amber-50/50 rounded-2xl border border-amber-100">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center font-black text-xs shadow-sm"><?php echo e($u->blood_group); ?></div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800 truncate"><?php echo e($u->name); ?></p>
                    <p class="text-[10px] text-gray-400">Joined <?php echo e($u->created_at->diffForHumans()); ?> · <?php echo e($u->city); ?></p>
                </div>
                <form method="POST" action="<?php echo e(route('admin.users.verify', $u->id)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-[10px] font-black hover:bg-blue-700 transition">
                        Verify User
                    </button>
                </form>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-center py-8 text-gray-400 text-sm italic font-medium">No pending verifications at the moment.</p>
            <?php endif; ?>
        </div>
    </div>

    
            <a href="<?php echo e(route('admin.requests')); ?>" class="text-xs font-bold text-red-600 hover:underline">Manage All →</a>
        </div>
        <div class="space-y-4">
            <?php $__currentLoopData = $recentRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-transparent hover:border-red-100 transition-all">
                <div class="w-10 h-10 bg-red-600 text-white rounded-xl flex items-center justify-center font-black text-xs"><?php echo e($req->blood_group); ?></div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-800 truncate"><?php echo e($req->patient_name); ?></p>
                    <p class="text-[10px] text-gray-400"><?php echo e($req->hospital_name); ?> · <?php echo e($req->city); ?></p>
                </div>
                <div class="text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full
                    <?php echo e($req->status === 'pending' ? 'bg-yellow-100 text-yellow-600' : ($req->status === 'approved' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600')); ?>">
                    <?php echo e($req->status); ?>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Chart 1: Blood Group Distribution
const bgData = <?php echo json_encode($bloodGroupData, 15, 512) ?>;
new Chart(document.getElementById('bloodGroupChart'), {
    type: 'pie',
    data: {
        labels: Object.keys(bgData),
        datasets: [{
            data: Object.values(bgData),
            backgroundColor: ['#ef4444', '#f87171', '#dc2626', '#991b1b', '#3b82f6', '#22c55e', '#f59e0b', '#6366f1'],
            borderWidth: 0
        }]
    },
    options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10, weight: 'bold' } } } } }
});

// Chart 2: Donations Bar Graph
const donData = <?php echo json_encode($monthlyDonations, 15, 512) ?>;
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
new Chart(document.getElementById('donationsChart'), {
    type: 'bar',
    data: {
        labels: Object.keys(donData).map(m => months[parseInt(m)-1]),
        datasets: [{
            label: 'Donations',
            data: Object.values(donData),
            backgroundColor: '#dc2626',
            borderRadius: 8
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

// Chart 3: Vault Status
new Chart(document.getElementById('vaultChart'), {
    type: 'doughnut',
    data: {
        labels: ['Total Credits', 'Redeemed'],
        datasets: [{
            data: [<?php echo e($stats['total_credits']); ?>, <?php echo e($stats['total_donations']); ?>],
            backgroundColor: ['#a855f7', '#e9d5ff'],
            borderWidth: 0
        }]
    },
    options: { cutout: '70%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10, weight: 'bold' } } } } }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>