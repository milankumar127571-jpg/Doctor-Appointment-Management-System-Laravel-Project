

<?php $__env->startSection('title', 'Appointment Details'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <h1>Appointment Details</h1>
            <p>View the selected appointment information.</p>
        </div>

        <a href="<?php echo e(route('appointments.index')); ?>" class="btn btn-secondary">
            Back to List
        </a>
    </div>

    <section class="panel details">
        <div class="detail-row">
            <strong>Patient Name</strong>
            <span><?php echo e($appointment->patient_name); ?></span>
        </div>

        <div class="detail-row">
            <strong>Contact Number</strong>
            <span><?php echo e($appointment->contact_number); ?></span>
        </div>

        <div class="detail-row">
            <strong>Doctor</strong>
            <span><?php echo e($appointment->doctor_name); ?></span>
        </div>

        <div class="detail-row">
            <strong>Date</strong>
            <span><?php echo e($appointment->appointment_date->format('d M Y')); ?></span>
        </div>

        <div class="detail-row">
            <strong>Time</strong>
            <span><?php echo e(substr($appointment->appointment_time, 0, 5)); ?></span>
        </div>

        <div class="detail-row">
            <strong>Status</strong>
            <span><?php echo e($appointment->status); ?></span>
        </div>

        <div class="detail-row">
            <strong>Reason for Visit</strong>
            <span><?php echo e($appointment->reason ?: 'Not provided'); ?></span>
        </div>

        <div class="form-actions">
            <a href="<?php echo e(route('appointments.edit', $appointment)); ?>"
               class="btn btn-primary">
                Edit / Reschedule
            </a>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Doctor-Appointment-Management-System\resources\views/appointments/show.blade.php ENDPATH**/ ?>