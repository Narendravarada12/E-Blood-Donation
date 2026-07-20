<?php $__env->startSection('title', 'Donation History — E-Blood'); ?>
<?php $__env->startSection('page-title', 'My Donations'); ?>
<?php $__env->startSection('page-subtitle', 'Your complete blood donation history'); ?>

<?php $__env->startSection('content'); ?>
<?php if($donations->count()): ?>
<div class="card">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Hospital</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Patient</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Blood</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Units</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $don): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                <td class="px-4 py-3 text-gray-400"><?php echo e($donations->firstItem() + $i); ?></td>
                <td class="px-4 py-3 font-medium text-gray-800"><?php echo e($don->bloodRequest->hospital_name ?? 'N/A'); ?></td>
                <td class="px-4 py-3 text-gray-600"><?php echo e($don->bloodRequest->patient_name ?? 'N/A'); ?></td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center justify-center w-10 h-7 bg-red-100 text-red-700 rounded-lg text-xs font-bold">
                        <?php echo e($don->bloodRequest->blood_group ?? '—'); ?>

                    </span>
                </td>
                <td class="px-4 py-3 text-gray-600"><?php echo e($don->units); ?></td>
                <td class="px-4 py-3 text-gray-600"><?php echo e($don->donated_at->format('d M Y')); ?></td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        <?php echo e($don->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'); ?>">
                        <?php echo e(ucfirst($don->status)); ?>

                    </span>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<div class="mt-4"><?php echo e($donations->links()); ?></div>
<?php else: ?>
<div class="card text-center py-16">
    <div class="text-5xl mb-4">🩸</div>
    <h3 class="text-lg font-semibold text-gray-700">No donations yet</h3>
    <p class="text-gray-400 text-sm mt-1">Find a blood request and make your first donation!</p>
    <a href="<?php echo e(route('user.requests')); ?>" class="btn-primary mt-5 inline-flex">Browse Requests →</a>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/laxmi/Desktop/eblood/resources/views/user/donations.blade.php ENDPATH**/ ?>