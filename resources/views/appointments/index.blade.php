@extends('layouts.app')

@section('title', 'Appointments')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Appointments</h1>
            <p>Manage clinic appointments in one place.</p>
        </div>

        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            + New Appointment
        </a>
    </div>

    <section class="panel">
        <form action="{{ route('appointments.index') }}" method="GET">
            <div class="filters">
                <input
                    type="search"
                    name="search"
                    placeholder="Search patient or doctor..."
                    value="{{ request('search') }}"
                >

                <input
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                >

                <select name="status">
                    <option value="">All Statuses</option>
                    @foreach (['Pending', 'Confirmed', 'Completed', 'Cancelled'] as $status)
                        <option
                            value="{{ $status }}"
                            @selected(request('status') === $status)
                        >
                            {{ $status }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary">Search</button>

                <a href="{{ route('appointments.index') }}" class="btn btn-secondary">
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
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->patient_name }}</td>
                            <td>{{ $appointment->contact_number }}</td>
                            <td>{{ $appointment->doctor_name }}</td>
                            <td>{{ $appointment->appointment_date->format('d M Y') }}</td>
                            <td>{{ substr($appointment->appointment_time, 0, 5) }}</td>
                            <td>
                                <span class="status status-{{ strtolower($appointment->status) }}">
                                    {{ $appointment->status }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-small btn-secondary"
                                       href="{{ route('appointments.show', $appointment) }}">
                                        View
                                    </a>

                                    <a class="btn btn-small btn-primary"
                                       href="{{ route('appointments.edit', $appointment) }}">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('appointments.destroy', $appointment) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete this appointment?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-small btn-danger" type="submit">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                No appointments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $appointments->links() }}
        </div>
    </section>
@endsection
