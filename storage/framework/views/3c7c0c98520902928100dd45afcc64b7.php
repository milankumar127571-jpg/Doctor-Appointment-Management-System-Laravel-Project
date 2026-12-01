

<?php $__env->startSection('title', 'Appointments'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-heading">
        <div>
            <h1>Appointments</h1>
            <p>Manage clinic appointments in one place.</p>
        </div>

        <a href="<?php echo e(route('appointments.create')); ?>" class="btn btn-primary">
            + New Appointment
        </a>
    </div>

    <section class="panel">
        <form action="<?php echo e(route('appointments.index')); ?>" method="GET">
            <div class="filters">
                <input
                    type="search"
                    name="search"
                    placeholder="Search patient or doctor..."
                    value="<?php echo e(request('search')); ?>"
                >

                <input
                    type="date"
                    name="date"
                    value="<?php echo e(request('date')); ?>"
                >

                <select name="status">
                    <option value="">All Statuses</option>
                    <?php $__currentLoopData = ['Pending', 'Confirmed', 'Completed', 'Cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option
                            value="<?php echo e($status); ?>"
                            <?php if(request('status') === $status): echo 'selected'; endif; ?>
                        >
                            <?php echo e($status); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <button type="submit" class="btn btn-primary">Search</button>

                <a href="<?php echo e(route('appointments.index')); ?>" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Contact</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($appointment->patient_name); ?></td>
                            <td><?php echo e($appointment->contact_number); ?></td>
                            <td><?php echo e($appointment->doctor_name); ?></td>
                            <td><?php echo e($appointment->appointment_date->format('d M Y')); ?></td>
                            <td><?php echo e(substr($appointment->appointment_time, 0, 5)); ?></td>
                            <td>
                                <span class="status status-<?php echo e(strtolower($appointment->status)); ?>">
                                    <?php echo e($appointment->status); ?>

                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-small btn-secondary"
                                       href="<?php echo e(route('appointments.show', $appointment)); ?>">
                                        View
                                    </a>

                                    <a class="btn btn-small btn-primary"
                                       href="<?php echo e(route('appointments.edit', $appointment)); ?>">
                                        Edit
                                    </a>

                                    <form
                                        action="<?php echo e(route('appointments.destroy', $appointment)); ?>"
                                        method="POST"
                                        onsubmit="return confirm('Delete this appointment?')"
                                    >
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button class="btn btn-small btn-danger" type="submit">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                No appointments found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <?php echo e($appointments->links()); ?>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Doctor-Appointment-Management-System\resources\views/appointments/index.blade.php ENDPATH**/ ?>