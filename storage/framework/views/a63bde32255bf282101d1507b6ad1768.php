

<?php $__env->startSection('title', 'Edit Appointment'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <h1>Edit Appointment</h1>
            <p>Update details or reschedule the appointment.</p>
        </div>
    </div>

    <section class="panel">
        <form
            action="<?php echo e(route('appointments.update', $appointment)); ?>"
            method="POST"
        >
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <?php echo $__env->make('partials.appointment-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Doctor-Appointment-Management-System\resources\views/appointments/edit.blade.php ENDPATH**/ ?>