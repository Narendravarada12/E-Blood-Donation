<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin — E-Blood'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        .admin-sidebar { background: #1e293b; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 text-slate-300; }
        .sidebar-link:hover { @apply bg-white/10 text-white; }
        .sidebar-link.active { @apply bg-red-600 text-white; }
        .card { @apply bg-white rounded-2xl shadow-sm border border-gray-100 p-6; }
        .btn-primary { @apply inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition text-sm; }
        .btn-success { @apply inline-flex items-center gap-2 px-3 py-1.5 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 transition text-xs; }
        .btn-danger  { @apply inline-flex items-center gap-2 px-3 py-1.5 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition text-xs; }
        .btn-warning { @apply inline-flex items-center gap-2 px-3 py-1.5 bg-yellow-500 text-white rounded-lg font-medium hover:bg-yellow-600 transition text-xs; }
        .input { @apply w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-400; }
        .table-th { @apply px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider; }
        .table-td { @apply px-4 py-3 text-sm text-gray-700; }
    </style>
</head>
<body class="bg-gray-50 font-sans">

<div class="flex min-h-screen">
    <aside class="w-64 admin-sidebar text-white flex flex-col fixed h-screen z-30">
        <div class="px-6 py-5 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-red-600 rounded-xl flex items-center justify-center text-lg">🩸</div>
                <div>
                    <div class="font-bold text-base">E-Blood Admin</div>
                    <div class="text-xs text-slate-400">Control Panel</div>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 flex flex-col">
            <a href="<?php echo e(route('admin.dashboard')); ?>" 
               class="flex items-center gap-4 px-4 py-3.5 rounded-2xl text-sm font-bold transition-all duration-300 <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-white/5 hover:text-white'); ?>">
                <i class="fa-solid fa-chart-pie w-6 text-center text-lg"></i> 
                <span>Dashboard</span>
            </a>
            
            <a href="<?php echo e(route('admin.users')); ?>" 
               class="flex items-center gap-4 px-4 py-3.5 rounded-2xl text-sm font-bold transition-all duration-300 <?php echo e(request()->routeIs('admin.users') ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-white/5 hover:text-white'); ?>">
                <i class="fa-solid fa-users-gear w-6 text-center text-lg"></i> 
                <span>Manage Users</span>
            </a>
            
            <a href="<?php echo e(route('admin.requests')); ?>" 
               class="flex items-center gap-4 px-4 py-3.5 rounded-2xl text-sm font-bold transition-all duration-300 <?php echo e(request()->routeIs('admin.requests') ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-white/5 hover:text-white'); ?>">
                <i class="fa-solid fa-droplet w-6 text-center text-lg"></i> 
                <span>Blood Requests</span>
            </a>
            
            <a href="<?php echo e(route('admin.donations')); ?>" 
               class="flex items-center gap-4 px-4 py-3.5 rounded-2xl text-sm font-bold transition-all duration-300 <?php echo e(request()->routeIs('admin.donations') ? 'bg-red-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-400 hover:bg-white/5 hover:text-white'); ?>">
                <i class="fa-solid fa-hand-holding-heart w-6 text-center text-lg"></i> 
                <span>Donations</span>
            </a>
        </nav>

        <div class="px-3 py-4 border-t border-white/10">
            <div class="px-3 py-2 mb-2 text-sm text-slate-300">
                <i class="fa-solid fa-shield-halved mr-2"></i>
                <?php echo e(auth('admin')->user()->name ?? 'Admin'); ?>

            </div>
            <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="sidebar-link w-full text-slate-400 hover:text-white">
                    <i class="fa-solid fa-right-from-bracket w-5"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 ml-64 flex flex-col">
        <header class="bg-white border-b border-gray-100 px-8 py-4 flex items-center justify-between sticky top-0 z-20">
            <h1 class="text-lg font-semibold text-gray-800"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
            <span class="text-sm text-gray-400"><?php echo e(now()->format('D, d M Y')); ?></span>
        </header>

        <main class="flex-1 px-8 py-6">
            <?php if(session('success')): ?>
                <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                    <i class="fa-solid fa-circle-check"></i> <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <p><?php echo e($e); ?></p> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/layouts/admin.blade.php ENDPATH**/ ?>