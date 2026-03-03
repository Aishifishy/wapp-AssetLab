

<?php $__env->startSection('title', 'Equipment Request Status Updated'); ?>

<?php $__env->startSection('content'); ?>
<div class="header">
    <h1>Equipment Request Update</h1>
    <p class="subtitle">
        <?php if($equipmentRequest->status === 'approved'): ?>
            ✅ Request Approved
        <?php elseif($equipmentRequest->status === 'rejected'): ?>
            ❌ Request Rejected
        <?php elseif($equipmentRequest->status === 'returned'): ?>
            🔄 Equipment Returned
        <?php elseif($equipmentRequest->status === 'cancelled'): ?>
            ⚪ Request Cancelled
        <?php else: ?>
            📋 Status Updated
        <?php endif; ?>
    </p>
</div>

<div class="content">
    <p><strong>Hello <?php echo e($user->name); ?>!</strong></p>
    
    <p>
        <?php if($equipmentRequest->status === 'approved'): ?>
            Great news! Your equipment borrow request has been <strong>approved</strong>. You can now proceed to collect the equipment.
        <?php elseif($equipmentRequest->status === 'rejected'): ?>
            We regret to inform you that your equipment borrow request has been <strong>rejected</strong>.
        <?php elseif($equipmentRequest->status === 'returned'): ?>
            Thank you for returning the equipment. Your borrow request has been marked as <strong>completed</strong>.
        <?php elseif($equipmentRequest->status === 'cancelled'): ?>
            Your equipment borrow request has been <strong>cancelled</strong> as requested.
        <?php else: ?>
            Your equipment borrow request status has been updated.
        <?php endif; ?>
    </p>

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
            <span class="info-label">Quantity:</span>
            <span class="info-value"><?php echo e($equipmentRequest->quantity); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Previous Status:</span>
            <span class="info-value"><?php echo e(ucfirst($previousStatus ?? 'Unknown')); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Current Status:</span>
            <span class="info-value">
                <?php if($equipmentRequest->status === 'approved'): ?>
                    <span class="status-badge success">✅ Approved</span>
                <?php elseif($equipmentRequest->status === 'rejected'): ?>
                    <span class="status-badge cancelled">❌ Rejected</span>
                <?php elseif($equipmentRequest->status === 'returned'): ?>
                    <span class="status-badge success">🔄 Returned</span>
                <?php elseif($equipmentRequest->status === 'cancelled'): ?>
                    <span class="status-badge cancelled">⚪ Cancelled</span>
                <?php else: ?>
                    <span class="status-badge pending"><?php echo e(ucfirst($equipmentRequest->status)); ?></span>
                <?php endif; ?>
            </span>
        </div>
    </div>

    <?php if($equipmentRequest->status === 'approved'): ?>
        <div class="alert alert-success">
            <strong>🎉 Next Steps:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Collect your equipment from the designated location</li>
                <li><strong>Borrow Date:</strong> <?php echo e(\Carbon\Carbon::parse($equipmentRequest->borrow_date)->format('F j, Y')); ?></li>
                <li><strong>Return Date:</strong> <?php echo e(\Carbon\Carbon::parse($equipmentRequest->expected_return_date)->format('F j, Y')); ?></li>
                <li>Inspect the equipment before accepting</li>
                <li>Report any issues immediately</li>
            </ul>
        </div>

        <?php if($equipmentRequest->admin_notes): ?>
        <p><strong>Administrator Notes:</strong></p>
        <div class="info-card">
            <p><?php echo e($equipmentRequest->admin_notes); ?></p>
        </div>
        <?php endif; ?>

        <div class="alert alert-warning">
            <strong>⚠️ Important Reminders:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Return the equipment on or before the due date</li>
                <li>Handle the equipment with care</li>
                <li>Report any damages immediately</li>
                <li>Late returns may result in penalties</li>
            </ul>
        </div>

    <?php elseif($equipmentRequest->status === 'rejected'): ?>
        <?php if($equipmentRequest->rejection_reason): ?>
        <p><strong>Reason for Rejection:</strong></p>
        <div class="info-card">
            <p><?php echo e($equipmentRequest->rejection_reason); ?></p>
        </div>
        <?php else: ?>
        <div class="alert alert-info">
            <p>No specific reason was provided for the rejection. Please contact the administrator for more details.</p>
        </div>
        <?php endif; ?>

        <div class="alert alert-info">
            <strong>💡 What you can do:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Review the reason for rejection</li>
                <li>Modify your request if possible</li>
                <li>Submit a new request with corrections</li>
                <li>Contact the administrator for clarification</li>
            </ul>
        </div>

    <?php elseif($equipmentRequest->status === 'returned'): ?>
        <div class="alert alert-success">
            <strong>✅ Return Confirmed:</strong>
            <br>Thank you for returning the equipment in good condition. Your borrowing record has been updated.
        </div>

        <?php if($equipmentRequest->return_notes): ?>
        <p><strong>Return Notes:</strong></p>
        <div class="info-card">
            <p><?php echo e($equipmentRequest->return_notes); ?></p>
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="info-card">
        <div class="info-item">
            <span class="info-label">Updated:</span>
            <span class="info-value"><?php echo e($equipmentRequest->updated_at->format('F j, Y \a\t g:i A')); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Original Request:</span>
            <span class="info-value"><?php echo e($equipmentRequest->created_at->format('F j, Y \a\t g:i A')); ?></span>
        </div>
    </div>

    <p>If you have any questions about this update, please contact the equipment administrator.</p>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('emails.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\wapp-AssetLab\resources\views/emails/equipment/request-status-changed.blade.php ENDPATH**/ ?>