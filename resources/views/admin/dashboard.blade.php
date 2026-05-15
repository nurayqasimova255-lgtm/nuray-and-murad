@extends('layouts.app')

@section('title', 'Admin Panel')

@section('content')
    <h4 class="mb-4"><i class="bi bi-speedometer2"></i> Admin Dashboard</h4>

    {{-- Statistika --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #1a73e8, #0d47a1);">
                <i class="bi bi-people fs-2"></i>
                <h3 class="mt-2">{{ $stats['total_users'] }}</h3>
                <p class="mb-0">Ümumi İstifadəçi</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="bi bi-person-badge fs-2"></i>
                <h3 class="mt-2">{{ $stats['total_doctors'] }}</h3>
                <p class="mb-0">Həkim</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="bi bi-hourglass-split fs-2"></i>
                <h3 class="mt-2">{{ $stats['pending_appointments'] }}</h3>
                <p class="mb-0">Gözləyən Bron</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
                <i class="bi bi-calendar-check fs-2"></i>
                <h3 class="mt-2">{{ $stats['total_appointments'] }}</h3>
                <p class="mb-0">Ümumi Bron</p>
            </div>
        </div>
    </div>

    {{-- Bron statistikası --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center p-3">
                <h2 class="text-success">{{ $stats['confirmed_appointments'] }}</h2>
                <p class="text-muted mb-0">Təsdiqlənmiş</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-3">
                <h2 class="text-danger">{{ $stats['rejected_appointments'] }}</h2>
                <p class="text-muted mb-0">Rədd edilmiş</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-3">
                <h2 class="text-warning">{{ $stats['pending_appointments'] }}</h2>
                <p class="text-muted mb-0">Gözləyən</p>
            </div>
        </div>
    </div>

    {{-- Son bronlar --}}
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history"></i> Son Bronlar
                </h5>
                <a href="{{ route('admin.appointments') }}" class="btn btn-sm btn-outline-primary">
                    Hamısını gör
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                    <tr>
                        <th>Pasiyent</th>
                        <th>Həkim</th>
                        <th>Tarix</th>
                        <th>Vaxt</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($recentAppointments as $appointment)
                        @php
                            $status = match($appointment->status) {
                                'pending'   => ['label' => 'Gözləyir',    'color' => 'warning'],
                                'confirmed' => ['label' => 'Təsdiqləndi', 'color' => 'success'],
                                'rejected'  => ['label' => 'Rədd edildi', 'color' => 'danger'],
                                'cancelled' => ['label' => 'Ləğv edildi', 'color' => 'secondary'],
                                default     => ['label' => 'Naməlum',     'color' => 'dark'],
                            };
                        @endphp
                        <tr>
                            <td>{{ $appointment->patient->name }}</td>
                            <td>{{ $appointment->doctor->user->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->timeSlot->date)->format('d.m.Y') }}</td>
                            <td>{{ substr($appointment->timeSlot->start_time, 0, 5) }}</td>
                            <td>
                                    <span class="badge bg-{{ $status['color'] }}">
                                        {{ $status['label'] }}
                                    </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Bron yoxdur</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
