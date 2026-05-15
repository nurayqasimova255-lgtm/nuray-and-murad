<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1a73e8 0%, #0d47a1 100%);
        }
        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .sidebar .brand {
            color: white;
            font-size: 1.3rem;
            font-weight: 700;
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 10px;
        }
        .main-content { padding: 30px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .stat-card { border-radius: 12px; color: white; padding: 20px; }
    </style>
</head>
<body>
<div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar p-3" style="width: 250px; min-width: 250px;">
        <div class="brand">
            <i class="bi bi-heart-pulse"></i> MyDoctor
        </div>

        {{-- Pasiyent Menyu --}}
        @if(auth()->user()->isPatient())
            <a href="{{ route('patient.dashboard') }}" class="{{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Ana Səhifə
            </a>
            <a href="{{ route('patient.doctors') }}" class="{{ request()->routeIs('patient.doctors') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Həkimlər
            </a>
            <a href="{{ route('patient.appointments') }}" class="{{ request()->routeIs('patient.appointments') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Bronlarım
            </a>
        @endif

        {{-- Həkim Menyu --}}
        @if(auth()->user()->isDoctor())
            <a href="{{ route('doctor.dashboard') }}" class="{{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Ana Səhifə
            </a>
            <a href="{{ route('doctor.slots') }}" class="{{ request()->routeIs('doctor.slots') ? 'active' : '' }}">
                <i class="bi bi-clock"></i> Vaxt Slotları
            </a>
            <a href="{{ route('doctor.appointments') }}" class="{{ request()->routeIs('doctor.appointments') ? 'active' : '' }}">
                <i class="bi bi-calendar2-week"></i> Bronlar
            </a>
        @endif

        {{-- Admin Menyu --}}
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.doctors') }}" class="{{ request()->routeIs('admin.doctors') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Həkimlər
            </a>
            <a href="{{ route('admin.appointments') }}" class="{{ request()->routeIs('admin.appointments') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> Bronlar
            </a>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <i class="bi bi-people"></i> İstifadəçilər
            </a>
        @endif

        {{-- Çıxış --}}
        <div style="position: absolute; bottom: 20px; width: 210px;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right"></i> Çıxış
                </button>
            </form>
        </div>
    </div>

    {{-- Əsas məzmun --}}
    <div class="flex-grow-1 main-content">
        {{-- Bildirişlər --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
