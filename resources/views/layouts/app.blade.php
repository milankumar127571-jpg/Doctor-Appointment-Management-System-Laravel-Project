<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Doctor-Appointment-Management-System')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<header class="topbar">
    <a class="brand" href="{{ route('appointments.index') }}">
        Doctor-Appointment-Management-System
    </a>

    <nav>
        <a href="{{ route('appointments.index') }}">Appointments</a>
        <a href="{{ route('appointments.create') }}">New Appointment</a>

        @auth
            <span class="user-name">{{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn btn-small btn-secondary">Logout</button>
            </form>
        @endauth
    </nav>
</header>

<main class="container">
    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    <h3>Doctor Appointment Management System</h3>
    <p>Created by Milan Kumar</p>
    <p>BCA Final Year Project Laravel | 2026</p>
    <p>&copy; 2026 All Rights Reserved</p>
</footer>

</body>
</html>