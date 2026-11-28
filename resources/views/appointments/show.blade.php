@extends('layouts.app')

@section('title', 'Appointment Details')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Appointment Details</h1>
            <p>View the selected appointment information.</p>
        </div>

        <a href="{{ route('appointments.index') }}" class="btn btn-secondary">
            Back to List
        </a>
    </div>

    <section class="panel details">
        <div class="detail-row">
            <strong>Patient Name</strong>
            <span>{{ $appointment->patient_name }}</span>
        </div>

        <div class="detail-row">
            <strong>Contact Number</strong>
            <span>{{ $appointment->contact_number }}</span>
        </div>

        <div class="detail-row">
            <strong>Doctor</strong>
            <span>{{ $appointment->doctor_name }}</span>
        </div>

        <div class="detail-row">
            <strong>Date</strong>
            <span>{{ $appointment->appointment_date->format('d M Y') }}</span>
        </div>

        <div class="detail-row">
            <strong>Time</strong>
            <span>{{ substr($appointment->appointment_time, 0, 5) }}</span>
        </div>

        <div class="detail-row">
            <strong>Status</strong>
            <span>{{ $appointment->status }}</span>
        </div>

        <div class="detail-row">
            <strong>Reason for Visit</strong>
            <span>{{ $appointment->reason ?: 'Not provided' }}</span>
        </div>

        <div class="form-actions">
            <a href="{{ route('appointments.edit', $appointment) }}"
               class="btn btn-primary">
                Edit / Reschedule
            </a>
        </div>
    </section>
@endsection
