@extends('layouts.app')

@section('title', 'Edit Appointment')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Edit Appointment</h1>
            <p>Update details or reschedule the appointment.</p>
        </div>
    </div>

    <section class="panel">
        <form
            action="{{ route('appointments.update', $appointment) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            @include('partials.appointment-form')
        </form>
    </section>
@endsection
