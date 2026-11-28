@php
    $isEdit = isset($appointment);
@endphp

<div class="form-grid">
    <div class="form-group">
        <label for="patient_name">Patient Name</label>
        <input type="text" id="patient_name" name="patient_name"
               value="{{ old('patient_name', $isEdit ? $appointment->patient_name : '') }}"
               required>
    </div>

    <div class="form-group">
        <label for="contact_number">Contact Number</label>
        <input type="text" id="contact_number" name="contact_number"
               value="{{ old('contact_number', $isEdit ? $appointment->contact_number : '') }}"
               maxlength="20" required>
    </div>

    <div class="form-group">
        <label for="doctor_name">Doctor Name</label>
        <input type="text" id="doctor_name" name="doctor_name"
               value="{{ old('doctor_name', $isEdit ? $appointment->doctor_name : '') }}"
               required>
    </div>

    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" required>
            @foreach (['Pending', 'Confirmed', 'Completed', 'Cancelled'] as $status)
                <option value="{{ $status }}"
                    @selected(old('status', $isEdit ? $appointment->status : 'Pending') === $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="appointment_date">Appointment Date</label>
        <input type="date" id="appointment_date" name="appointment_date"
               value="{{ old('appointment_date', $isEdit ? $appointment->appointment_date->format('Y-m-d') : '') }}"
               required>
    </div>

    <div class="form-group">
        <label for="appointment_time">Appointment Time</label>
        <input type="time" id="appointment_time" name="appointment_time"
               value="{{ old('appointment_time', $isEdit ? substr($appointment->appointment_time, 0, 5) : '') }}"
               required>
    </div>

    <div class="form-group full-width">
        <label for="reason">Reason for Visit</label>
        <textarea id="reason" name="reason" rows="4" maxlength="500">{{ old('reason', $isEdit ? $appointment->reason : '') }}</textarea>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">
        {{ $isEdit ? 'Update Appointment' : 'Save Appointment' }}
    </button>
    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a>
</div>