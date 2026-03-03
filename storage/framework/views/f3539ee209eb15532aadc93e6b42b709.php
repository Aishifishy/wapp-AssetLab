

<?php $__env->startSection('title', 'Equipment Borrow Request Submitted'); ?>

<?php $__env->startSection('content'); ?>
<div class="header">
    <h1>Equipment Request Submitted</h1>
</div>

<div class="content">
    <p><strong>Hello <?php echo e($user->name); ?>!</strong></p>
    
    <p>Your equipment borrow request has been successfully submitted and is now pending approval.</p>

    <div class="info-card">
        <div class="info-item">
            <span class="info-label">Request ID:</span>
            <span class="info-value">#<?php echo e($equipmentRequest->id); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Equipment:</span>
            <span class="info-value"><?php echo e($equipment->name); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Category:</span>
            <span class="info-value"><?php echo e($equipment->category->name ?? 'N/A'); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Requested From:</span>
            <span class="info-value"><?php echo e($equipmentRequest->requested_from->format('F j, Y \a\t g:i A')); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Requested Until:</span>
            <span class="info-value"><?php echo e($equipmentRequest->requested_until->format('F j, Y \a\t g:i A')); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Status:</span>
            <span class="info-value">
                <span class="status-badge pending">🕒 Pending Approval</span>
            </span>
        </div>
    </div>

    <div class="alert alert-info">
        <strong>📋 What happens next?</strong>
        <br>Your request has been sent to the equipment administrators for review. You will receive another email once your request has been approved or if any changes are needed.
    </div>

    <h3>Request Details</h3>
    <?php if($equipmentRequest->purpose): ?>
    <p><strong>Purpose:</strong></p>
    <p><?php echo e($equipmentRequest->purpose); ?></p>
    <?php endif; ?>



    <div class="alert alert-warning">
        <strong>⚠️ Important Reminders:</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>Please wait for approval before collecting the equipment</li>
            <li>Equipment must be returned on or before the expected return date</li>
            <li>Report any damages immediately to avoid penalties</li>
            <li>Contact the administrator if you need to cancel or modify your request</li>
        </ul>
    </div>

    <?php if($equipment->description): ?>
    <p><strong>Equipment Description:</strong> <?php echo e($equipment->description); ?></p>
    <?php endif; ?>

    <p><strong>Submitted on:</strong> <?php echo e($equipmentRequest->created_at->format('F j, Y \a\t g:i A')); ?></p>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('emails.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\wapp-AssetLab\resources\views/emails/equipment/request-submitted.blade.php ENDPATH**/ ?>