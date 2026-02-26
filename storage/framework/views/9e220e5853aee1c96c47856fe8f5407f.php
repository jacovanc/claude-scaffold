<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Library
        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <?php
                $user = auth()->user();
                $activeLoans = $user->loans()->whereIn('status', ['active', 'overdue'])->with('book')->latest()->get();
                $activeHolds = $user->holds()->where('status', 'active')->with('book')->orderBy('position')->get();
                $remaining   = max(0, $user->loan_limit - $activeLoans->count());
            ?>

            
            <?php $unreadNotifications = auth()->user()->unreadNotifications; ?>
            <?php if($unreadNotifications->isNotEmpty()): ?>
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold text-gray-800">Notifications</h3>
                    <form method="POST" action="<?php echo e(route('notifications.mark-read')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-xs text-indigo-600 hover:underline">Mark all as read</button>
                    </form>
                </div>
                <div class="bg-white shadow rounded-lg divide-y divide-gray-100">
                    <?php $__currentLoopData = $unreadNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="px-5 py-4">
                        <p class="text-sm text-gray-800">
                            Your hold for <strong><?php echo e($notification->data['book_title']); ?></strong> has been fulfilled.
                            Due <?php echo e(\Carbon\Carbon::parse($notification->data['due_at'])->toFormattedDateString()); ?>.
                        </p>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Books borrowed</p>
                    <p class="mt-1 text-3xl font-bold text-gray-900"><?php echo e($activeLoans->count()); ?></p>
                    <p class="mt-1 text-xs text-gray-400">limit: <?php echo e($user->loan_limit); ?></p>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Loans remaining</p>
                    <p class="mt-1 text-3xl font-bold <?php echo e($remaining === 0 ? 'text-red-600' : 'text-green-600'); ?>">
                        <?php echo e($remaining); ?>

                    </p>
                    <p class="mt-1 text-xs text-gray-400">before you hit your limit</p>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">On hold</p>
                    <p class="mt-1 text-3xl font-bold text-gray-900"><?php echo e($activeHolds->count()); ?></p>
                    <p class="mt-1 text-xs text-gray-400">books in your waitlists</p>
                </div>
            </div>

            
            <?php if($activeLoans->isNotEmpty()): ?>
            <div>
                <h3 class="mb-3 font-semibold text-gray-800">Currently borrowed</h3>
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = $activeLoans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($loan->book->title); ?></td>
                                <td class="px-6 py-4 text-sm <?php echo e($loan->status === 'overdue' ? 'text-red-600 font-medium' : 'text-gray-600'); ?>">
                                    <?php echo e($loan->due_at->toFormattedDateString()); ?>

                                </td>
                                <td class="px-6 py-4">
                                    <?php if($loan->status === 'overdue'): ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Overdue</span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="<?php echo e(route('loans.return', $loan)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit"
                                            class="px-3 py-1.5 bg-gray-600 text-white text-xs font-medium rounded hover:bg-gray-700">
                                            Return
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($activeHolds->isNotEmpty()): ?>
            <div>
                <h3 class="mb-3 font-semibold text-gray-800">Your waitlists</h3>
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Queue position</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = $activeHolds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hold): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($hold->book->title); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600">#<?php echo e($hold->position); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <?php if($activeLoans->isEmpty() && $activeHolds->isEmpty()): ?>
            <div class="bg-white rounded-lg shadow p-10 text-center">
                <p class="text-gray-500 mb-4">You have no active loans or holds.</p>
                <a href="<?php echo e(route('books.index')); ?>"
                   class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                    Browse the catalogue
                </a>
            </div>
            <?php endif; ?>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Repositories\scaffold\resources\views/dashboard.blade.php ENDPATH**/ ?>