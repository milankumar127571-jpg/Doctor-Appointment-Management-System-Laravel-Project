

<?php $__env->startSection('title', 'New Appointment'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <h1>New Appointment</h1>
            <p>Enter the patient's appointment details.</p>
        </div>
    </div>

    <section class="panel">
        <form action="<?php echo e(route('appointments.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <?php echo $__env->make('partials.appointment-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </form>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Doctor-Appointment-Management-System\resources\views/appointments/create.blade.php ENDPATH**/ ?>