

<?php $__env->startSection('title', 'Laboratory Reservation Status Updated'); ?>

<?php $__env->startSection('content'); ?>
<div class="header">
    <h1>Reservation Update</h1>
    <p class="subtitle">
        <?php if($reservation->status === 'approved'): ?>
            ✅ Reservation Approved
        <?php elseif($reservation->status === 'rejected'): ?>
            ❌ Reservation Rejected
        <?php elseif($reservation->status === 'cancelled'): ?>
            ⚪ Reservation Cancelled
        <?php elseif($reservation->status === 'completed'): ?>
            🎉 Reservation Completed
        <?php else: ?>
            📋 Status Updated
        <?php endif; ?>
    </p>
</div>

<div class="content">
    <p><strong>Hello <?php echo e($user->name); ?>!</strong></p>
    
    <p>
        <?php if($reservation->status === 'approved'): ?>
            Excellent! Your laboratory reservation has been <strong>approved</strong>. You can now use the laboratory during your scheduled time.
        <?php elseif($reservation->status === 'rejected'): ?>
            We regret to inform you that your laboratory reservation has been <strong>rejected</strong>.
        <?php elseif($reservation->status === 'cancelled'): ?>
            Your laboratory reservation has been <strong>cancelled</strong> as requested.
        <?php elseif($reservation->status === 'completed'): ?>
            Your laboratory session has been marked as <strong>completed</strong>. Thank you for using the facilities responsibly.
        <?php else: ?>
            Your laboratory reservation status has been updated.
        <?php endif; ?>
    </p>

    <div class="info-card">
        <div class="info-item">
            <span class="info-label">Reservation ID:</span>
            <span class="info-value">#<?php echo e($reservation->id); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Laboratory:</span>
            <span class="info-value"><?php echo e($laboratory->name); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Date:</span>
            <span class="info-value"><?php echo e($reservation->reservation_date->format('F j, Y')); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Time:</span>
            <span class="info-value">
                <?php echo e(\Carbon\Carbon::parse($reservation->start_time)->format('g:i A')); ?> - 
                <?php echo e(\Carbon\Carbon::parse($reservation->end_time)->format('g:i A')); ?>

            </span>
        </div>
        <div class="info-item">
            <span class="info-label">Previous Status:</span>
            <span class="info-value"><?php echo e(ucfirst($previousStatus ?? 'Unknown')); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Current Status:</span>
            <span class="info-value">
                <?php if($reservation->status === 'approved'): ?>
                    <span class="status-badge success">✅ Approved</span>
                <?php elseif($reservation->status === 'rejected'): ?>
                    <span class="status-badge cancelled">❌ Rejected</span>
                <?php elseif($reservation->status === 'cancelled'): ?>
                    <span class="status-badge cancelled">⚪ Cancelled</span>
                <?php elseif($reservation->status === 'completed'): ?>
                    <span class="status-badge success">🎉 Completed</span>
                <?php else: ?>
                    <span class="status-badge pending"><?php echo e(ucfirst($reservation->status)); ?></span>
                <?php endif; ?>
            </span>
        </div>
    </div>

    <?php if($reservation->status === 'approved'): ?>
        <div class="alert alert-success">
            <strong>🎉 Your laboratory session is confirmed!</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li><strong>Laboratory:</strong> <?php echo e($laboratory->name); ?></li>
                <li><strong>Date & Time:</strong> <?php echo e($reservation->reservation_date->format('F j, Y')); ?> at <?php echo e(\Carbon\Carbon::parse($reservation->start_time)->format('g:i A')); ?> - <?php echo e(\Carbon\Carbon::parse($reservation->end_time)->format('g:i A')); ?></li>
                <li><strong>Location:</strong> <?php echo e($laboratory->building); ?>, Room <?php echo e($laboratory->room_number); ?></li>
                <li><strong>Capacity:</strong> <?php echo e($laboratory->capacity); ?> students</li>
            </ul>
        </div>

        <?php if($reservation->admin_notes): ?>
        <p><strong>Administrator Notes:</strong></p>
        <div class="info-card">
            <p><?php echo e($reservation->admin_notes); ?></p>
        </div>
        <?php endif; ?>

        <div class="alert alert-warning">
            <strong>📋 Important Guidelines:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Arrive on time for your scheduled session</li>
                <li>Follow all laboratory safety protocols and rules</li>
                <li>Clean up after your session</li>
                <li>Report any equipment issues immediately</li>
                <li>Notify administration if you need to cancel (at least 24 hours in advance)</li>
            </ul>
        </div>

    <?php elseif($reservation->status === 'rejected'): ?>
        <?php if($reservation->rejection_reason): ?>
        <p><strong>Reason for Rejection:</strong></p>
        <div class="info-card">
            <p><?php echo e($reservation->rejection_reason); ?></p>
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
                <li>Check for alternative time slots</li>
                <li>Submit a new reservation with different dates/times</li>
                <li>Contact the laboratory administrator for guidance</li>
            </ul>
        </div>

    <?php elseif($reservation->status === 'completed'): ?>
        <div class="alert alert-success">
            <strong>✅ Session Completed:</strong>
            <br>Thank you for using the laboratory facilities responsibly. We hope your session was productive!
        </div>

        <?php if($reservation->admin_notes): ?>
        <p><strong>Session Notes:</strong></p>
        <div class="info-card">
            <p><?php echo e($reservation->admin_notes); ?></p>
        </div>
        <?php endif; ?>

        <div class="alert alert-info">
            <strong>📝 Feedback Welcome:</strong>
            <br>If you have any feedback about your laboratory experience, please don't hesitate to contact the administration.
        </div>
    <?php endif; ?>

    <h3>Original Reservation Details</h3>
    <div class="info-card">
        <div class="info-item">
            <span class="info-label">Purpose:</span>
            <span class="info-value"><?php echo e($reservation->purpose); ?></span>
        </div>
        <?php if($reservation->num_students): ?>
        <div class="info-item">
            <span class="info-label">Number of Students:</span>
            <span class="info-value"><?php echo e($reservation->num_students); ?></span>
        </div>
        <?php endif; ?>
        <?php if($reservation->course_code): ?>
        <div class="info-item">
            <span class="info-label">Course Code:</span>
            <span class="info-value"><?php echo e($reservation->course_code); ?></span>
        </div>
        <?php endif; ?>
        <?php if($reservation->subject): ?>
        <div class="info-item">
            <span class="info-label">Subject:</span>
            <span class="info-value"><?php echo e($reservation->subject); ?></span>
        </div>
        <?php endif; ?>
        <?php if($reservation->section): ?>
        <div class="info-item">
            <span class="info-label">Section:</span>
            <span class="info-value"><?php echo e($reservation->section); ?></span>
        </div>
        <?php endif; ?>
        <div class="info-item">
            <span class="info-label">Submitted:</span>
            <span class="info-value"><?php echo e($reservation->created_at->format('F j, Y \a\t g:i A')); ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Updated:</span>
            <span class="info-value"><?php echo e($reservation->updated_at->format('F j, Y \a\t g:i A')); ?></span>
        </div>
    </div>

    <p>If you have any questions about this update, please contact the laboratory administrator.</p>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('emails.base', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\wapp-AssetLab\resources\views/emails/laboratory/reservation-status-changed.blade.php ENDPATH**/ ?>