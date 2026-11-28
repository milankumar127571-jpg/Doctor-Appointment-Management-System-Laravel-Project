<?php
    $isEdit = isset($appointment);
?>

<div class="form-grid">
    <div class="form-group">
        <label for="patient_name">Patient Name</label>
        <input type="text" id="patient_name" name="patient_name"
               value="<?php echo e(old('patient_name', $isEdit ? $appointment->patient_name : '')); ?>"
               required>
    </div>

    <div class="form-group">
        <label for="contact_number">Contact Number</label>
        <input type="text" id="contact_number" name="contact_number"
               value="<?php echo e(old('contact_number', $isEdit ? $appointment->contact_number : '')); ?>"
               maxlength="20" required>
    </div>

    <div class="form-group">
        <label for="doctor_name">Doctor Name</label>
        <input type="text" id="doctor_name" name="doctor_name"
               value="<?php echo e(old('doctor_name', $isEdit ? $appointment->doctor_name : '')); ?>"
               required>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            <?php $__currentLoopData = ['Pending', 'Confirmed', 'Completed', 'Cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($status); ?>"
                    <?php if(old('status', $isEdit ? $appointment->status : 'Pending') === $status): echo 'selected'; endif; ?>>
                    <?php echo e($status); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="form-group">
        <label for="appointment_date">Appointment Date</label>
        <input type="date" id="appointment_date" name="appointment_date"
               value="<?php echo e(old('appointment_date', $isEdit ? $appointment->appointment_date->format('Y-m-d') : '')); ?>"
               required>
    </div>

    <div class="form-group">
        <label for="appointment_time">Appointment Time</label>
        <input type="time" id="appointment_time" name="appointment_time"
               value="<?php echo e(old('appointment_time', $isEdit ? substr($appointment->appointment_time, 0, 5) : '')); ?>"
               required>
    </div>

    <div class="form-group full-width">
        <label for="reason">Reason for Visit</label>
        <textarea id="reason" name="reason" rows="4" maxlength="500"><?php echo e(old('reason', $isEdit ? $appointment->reason : '')); ?></textarea>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">
        <?php echo e($isEdit ? 'Update Appointment' : 'Save Appointment'); ?>

    </button>
    <a href="<?php echo e(route('appointments.index')); ?>" class="btn btn-secondary">Cancel</a>
</div><?php /**PATH C:\laragon\www\Doctor-Appointment-Management-System\resources\views/partials/appointment-form.blade.php ENDPATH**/ ?>