  

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard Overview'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <!-- Equipment Overview -->
    <div class="col-12 col-lg-6 mb-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="d-flex justify-content-between align-items-center mb-6">
                <h3 class="text-lg font-semibold">Equipment Status</h3>
                <i class="fas fa-tools text-blue-500 text-2xl"></i>
            </div>
            <div class="row g-2">
                <div class="col-12 col-sm-4">
                    <div class="p-3 bg-blue-50 rounded-lg text-center">
                        <div class="text-gray-600 text-sm">Total Equipment</div>
                        <div class="font-bold text-blue-600 text-xl mt-2"><?php echo e($totalEquipment ?? 0); ?></div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="p-3 bg-yellow-50 rounded-lg text-center">
                        <div class="text-gray-600 text-sm">Currently Borrowed</div>
                        <div class="font-bold text-yellow-600 text-xl mt-2"><?php echo e($borrowedEquipment ?? 0); ?></div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="p-3 bg-red-50 rounded-lg text-center">
                        <div class="text-gray-600 text-sm">Pending Requests</div>
                        <div class="font-bold text-red-600 text-xl mt-2"><?php echo e($pendingRequests ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <a href="<?php echo e(route('admin.equipment.index')); ?>" class="mt-4 d-inline-flex align-items-center text-blue-600 hover:text-blue-800 text-sm">
                Manage Equipment <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <!-- Laboratory Overview -->
    <div class="col-12 col-lg-6 mb-4">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="d-flex justify-content-between align-items-center mb-6">
                <h3 class="text-lg font-semibold">Laboratory Status</h3>
                <i class="fas fa-desktop text-green-500 text-2xl"></i>
            </div>
                        <div class="row g-2">
                <div class="col-12 col-sm-4">
                    <div class="p-3 bg-green-50 rounded-lg text-center">
                        <div class="text-gray-600 text-sm">Today's Bookings</div>
                        <div class="font-bold text-green-600 text-xl mt-2"><?php echo e($todaysBookings ?? 0); ?></div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="p-3 bg-orange-50 rounded-lg text-center">
                        <div class="text-gray-600 text-sm">Pending Reservation</div>
                        <div class="font-bold text-orange-600 text-xl mt-2"><?php echo e($pendingReservations ?? 0); ?></div>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="p-3 bg-purple-50 rounded-lg text-center">
                        <div class="text-gray-600 text-sm">Active Classes</div>
                        <div class="font-bold text-purple-600 text-xl mt-2"><?php echo e($activeClasses ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <a href="<?php echo e(route('admin.comlab.calendar')); ?>" class="mt-4 d-inline-flex align-items-center text-green-600 hover:text-green-800 text-sm">
                View Calendar <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="mt-8">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h3 class="text-xl font-semibold">Recent Activities</h3>
                
                <div class="d-flex align-items-center space-x-4">
                    <!-- Per Page Selector -->
                    <div class="flex items-center space-x-2">
                        <label for="perPageSelect" class="text-sm text-gray-600">Show:</label>
                        <select id="perPageSelect" class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-blue-500 focus:border-blue-500 w-20">
                            <option value="5" <?php echo e(request('per_page') == 5 ? 'selected' : ''); ?>>5</option>
                            <option value="10" <?php echo e(request('per_page') == 10 || !request('per_page') ? 'selected' : ''); ?>>10</option>
                            <option value="15" <?php echo e(request('per_page') == 15 ? 'selected' : ''); ?>>15</option>
                            <option value="25" <?php echo e(request('per_page') == 25 ? 'selected' : ''); ?>>25</option>
                            <option value="50" <?php echo e(request('per_page') == 50 ? 'selected' : ''); ?>>50</option>
                            <option value="100" <?php echo e(request('per_page') == 100 ? 'selected' : ''); ?>>100</option>
                        </select>
                        <span class="text-sm text-gray-600">per page</span>
                    </div>
                    
                    <!-- Activity Filter Buttons -->
                    <div class="inline-flex rounded-md shadow-sm">
                        <a href="<?php echo e(route('admin.dashboard', array_merge(request()->query(), ['activity_type' => 'all', 'page' => 1]))); ?>" 
                           class="px-4 py-2 text-sm font-medium <?php echo e($activityType == 'all' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'); ?> border border-gray-300 rounded-l-md">
                            All
                        </a>
                        <a href="<?php echo e(route('admin.dashboard', array_merge(request()->query(), ['activity_type' => 'equipment', 'page' => 1]))); ?>" 
                           class="px-4 py-2 text-sm font-medium <?php echo e($activityType == 'equipment' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'); ?> border-t border-b border-r border-gray-300">
                            Equipment
                        </a>
                        <a href="<?php echo e(route('admin.dashboard', array_merge(request()->query(), ['activity_type' => 'laboratory', 'page' => 1]))); ?>" 
                           class="px-4 py-2 text-sm font-medium <?php echo e($activityType == 'laboratory' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'); ?> border-t border-b border-r border-gray-300 rounded-r-md">
                            Laboratory
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="p-4">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <?php echo e($activityType == 'laboratory' ? 'Laboratory' : 'Equipment'); ?>

                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php $__empty_1 = true; $__currentLoopData = $recentActivities ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo e($activity->created_at ? $activity->created_at->diffForHumans() : 'N/A'); ?>

                            </td>
                            <td class="px-4 py-4 text-sm text-gray-900">
                                <?php echo e($activity->description ?? 'N/A'); ?>

                                <?php if(isset($activity->notes) && $activity->notes): ?>
                                <p class="text-xs text-gray-500 mt-1"><?php echo e(Str::limit($activity->notes, 50)); ?></p>
                                <?php endif; ?>
                                <?php if(isset($activity->admin_info) && $activity->admin_info): ?>
                                <p class="text-xs text-blue-600 mt-1 font-medium"><?php echo e($activity->admin_info); ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                                <?php echo e($activity->user_name ?? 'N/A'); ?>

                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">
                                <?php echo e($activity->item_name ?? 'N/A'); ?> <br>
                                <small><?php echo e($activity->item_num ?? ''); ?></small>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex justify-center">
                                    <?php if (isset($component)) { $__componentOriginal8860cf004fec956b6e41d036eb967550 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8860cf004fec956b6e41d036eb967550 = $attributes; } ?>
<?php $component = App\View\Components\StatusBadge::resolve(['status' => $activity->status ?? 'unknown','type' => $activity->activity_type === 'equipment' ? 'request' : 'reservation'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\StatusBadge::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8860cf004fec956b6e41d036eb967550)): ?>
<?php $attributes = $__attributesOriginal8860cf004fec956b6e41d036eb967550; ?>
<?php unset($__attributesOriginal8860cf004fec956b6e41d036eb967550); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8860cf004fec956b6e41d036eb967550)): ?>
<?php $component = $__componentOriginal8860cf004fec956b6e41d036eb967550; ?>
<?php unset($__componentOriginal8860cf004fec956b6e41d036eb967550); ?>
<?php endif; ?>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm whitespace-nowrap">
                                <?php if($activity->activity_type === 'equipment'): ?>
                                    <a href="<?php echo e(route('admin.equipment.borrow-requests')); ?>" class="text-blue-600 hover:text-blue-900 font-medium">
                                        View Details
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo e(route('admin.laboratory.reservations')); ?>" class="text-blue-600 hover:text-blue-900 font-medium">
                                        View Details
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                                <?php if($activityType == 'laboratory'): ?>
                                    No laboratory activities found
                                <?php elseif($activityType == 'equipment'): ?>
                                    No equipment activities found
                                <?php else: ?>
                                    No recent activities found
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if($recentActivities instanceof \Illuminate\Pagination\LengthAwarePaginator && $recentActivities->hasPages()): ?>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-sm text-gray-600">
                    Showing <?php echo e($recentActivities->firstItem() ?? 0); ?> to <?php echo e($recentActivities->lastItem() ?? 0); ?> of <?php echo e($recentActivities->total()); ?> results
                </div>
                <div>
                    <?php echo e($recentActivities->appends(request()->query())->links()); ?>

                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Add any dashboard-specific JavaScript here
    // Per page functionality
    document.addEventListener('DOMContentLoaded', function() {
        const perPageSelect = document.getElementById('perPageSelect');
        if (perPageSelect) {
            perPageSelect.addEventListener('change', function() {
                const url = new URL(window.location);
                url.searchParams.set('per_page', this.value);
                url.searchParams.delete('page'); // Reset to first page when changing per_page
                window.location.href = url.toString();
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\wapp-AssetLab\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>