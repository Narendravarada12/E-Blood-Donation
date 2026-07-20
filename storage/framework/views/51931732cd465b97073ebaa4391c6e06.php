<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="text-center">
        <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
            Upgrade to <span class="text-red-600">Premium</span>
        </h2>
        <p class="mt-4 text-xl text-gray-600">
            Help us save more lives while enjoying exclusive donor benefits.
        </p>
    </div>

    <div class="mt-12 space-y-4 sm:mt-16 sm:space-y-0 sm:grid sm:grid-cols-2 sm:gap-6 lg:max-w-4xl lg:mx-auto xl:max-w-none xl:mx-0 xl:grid-cols-2">
        <!-- Basic Plan -->
        <div class="border border-gray-200 rounded-lg shadow-sm divide-y divide-gray-200 bg-white">
            <div class="p-6">
                <h2 class="text-lg leading-6 font-medium text-gray-900">Standard User</h2>
                <p class="mt-4 text-sm text-gray-500">Free forever to find donors and give blood.</p>
                <p class="mt-8">
                    <span class="text-4xl font-extrabold text-gray-900">₹0</span>
                    <span class="text-base font-medium text-gray-500">/mo</span>
                </p>
                <a href="<?php echo e(route('user.dashboard')); ?>" class="mt-8 block w-full bg-gray-100 border border-transparent rounded-md py-2 text-sm font-semibold text-gray-900 text-center hover:bg-gray-200">Current Plan</a>
            </div>
            <div class="pt-6 pb-8 px-6">
                <h3 class="text-xs font-medium text-gray-900 tracking-wide uppercase">What's included</h3>
                <ul role="list" class="mt-6 space-y-4">
                    <li class="flex space-x-3">
                        <!-- Heroicon name: solid/check -->
                        <svg class="flex-shrink-0 h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm text-gray-500">View Requests</span>
                    </li>
                    <li class="flex space-x-3">
                        <svg class="flex-shrink-0 h-5 w-5 text-green-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm text-gray-500">Post Requests</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Premium Plan -->
        <div class="border border-red-500 rounded-lg shadow-sm divide-y divide-gray-200 bg-white relative">
            <div class="absolute top-0 right-0 -mr-2 -mt-2 w-8 h-8 rounded-full bg-red-600 text-white flex items-center justify-center">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
            </div>
            <div class="p-6">
                <h2 class="text-lg leading-6 font-medium text-gray-900">Life Saver Premium</h2>
                <p class="mt-4 text-sm text-gray-500">Get priority matching and a verified badge.</p>
                <p class="mt-8">
                    <span class="text-4xl font-extrabold text-gray-900">₹99</span>
                    <span class="text-base font-medium text-gray-500">/mo</span>
                </p>
                <?php if(auth()->user()->is_premium): ?>
                    <button disabled class="mt-8 block w-full bg-green-500 border border-transparent rounded-md py-2 text-sm font-semibold text-white text-center">Active Premium Member</button>
                <?php else: ?>
                <form action="<?php echo e(route('user.premium.subscribe')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="mt-8 block w-full bg-red-600 border border-transparent rounded-md py-2 text-sm font-semibold text-white text-center hover:bg-red-700">Upgrade to Premium</button>
                </form>
                <?php endif; ?>
            </div>
            <div class="pt-6 pb-8 px-6">
                <h3 class="text-xs font-medium text-gray-900 tracking-wide uppercase">Everything in Standard, plus:</h3>
                <ul role="list" class="mt-6 space-y-4">
                    <li class="flex space-x-3">
                        <svg class="flex-shrink-0 h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm text-gray-500 font-semibold">Priority matching for donations</span>
                    </li>
                    <li class="flex space-x-3">
                        <svg class="flex-shrink-0 h-5 w-5 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm text-gray-500 font-semibold">Verified Premium Badge on Profile</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/laxmi/Desktop/eblood/resources/views/user/premium.blade.php ENDPATH**/ ?>