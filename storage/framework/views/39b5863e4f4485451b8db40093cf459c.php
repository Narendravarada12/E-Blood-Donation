<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — E-Blood</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-900">
<div class="w-full max-w-md px-4">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-600 rounded-2xl text-3xl mb-4">🩸</div>
        <h1 class="text-2xl font-bold text-white">Admin Panel</h1>
        <p class="text-slate-400 mt-1 text-sm">E-Blood Donation System</p>
    </div>
    <div class="bg-slate-800 rounded-2xl shadow-2xl p-8 border border-slate-700">
        <h2 class="text-lg font-bold text-white mb-6">Administrator Login</h2>
        <?php if($errors->any()): ?>
            <div class="mb-4 bg-red-900/50 border border-red-500 text-red-300 px-4 py-3 rounded-xl text-sm">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <p><?php echo e($e); ?></p> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('admin.login.post')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Email Address</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                       class="w-full px-4 py-2.5 bg-slate-700 border border-slate-600 text-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                       placeholder="admin@eblood.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2.5 bg-slate-700 border border-slate-600 text-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                       placeholder="••••••••">
            </div>
            <button type="submit" class="w-full py-3 bg-red-600 text-white font-semibold rounded-xl hover:bg-red-700 transition">
                <i class="fa-solid fa-shield-halved mr-2"></i>Sign In as Admin
            </button>
        </form>
        <div class="mt-6 pt-4 border-t border-slate-700 text-center">
            <a href="<?php echo e(route('login')); ?>" class="text-xs text-slate-400 hover:text-slate-200">← Back to user login</a>
        </div>
        <div class="mt-4 p-3 bg-slate-700/50 rounded-xl text-xs text-slate-400">
            <p class="font-medium text-slate-300 mb-1">Default credentials:</p>
            <p>Email: admin@eblood.com</p>
            <p>Password: admin@123</p>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\Users\hp\Downloads\eblood\eblood\resources\views/admin/login.blade.php ENDPATH**/ ?>