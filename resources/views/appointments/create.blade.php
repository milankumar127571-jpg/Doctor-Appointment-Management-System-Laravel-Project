@extends('layouts.app')

@section('title', 'New Appointment')

@section('content')
    <div class="page-heading">
        <div>
            <h1>New Appointment</h1>
            <p>Enter the patient's appointment details.</p>
        </div>
    </div>

    <section class="panel">
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf

            @include('partials.appointment-form')
        </form>
    </section>
@endsection
