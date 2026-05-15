@extends('layouts.app')

@section('title', 'Həkim Paneli')

@section('content')
    <h4 class="mb-4">
        <i class="bi bi-house"></i>
        Xoş gəlmisiniz, Dr. {{ auth()->user()->name }}!
    </h4>

    {{-- Statistika --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="bi bi-hourglass-split fs-2"></i>
                <h3 class="mt-2">{{ $pendingCount }}</h3>
                <p class="mb-0">Gözləyən Bron</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #1a73e8, #0d47a1);">
                <i class="bi bi-calendar-day fs-2"></i>
                <h3 class="mt-2">{{ $todayAppointments->count() }}</h3>
                <p class="mb-0">Bu Günkü Görüş</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="bi bi-person-badge fs-2"></i>
                <h3 class="mt-2">{{ $doctor->specialty }}</h3>
                <p class="mb-0">İxtisas</p>
            </div>
        </div>
    </div>

    {{-- Bu günkü görüşlər --}}
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">
                    <i class="bi bi-calendar-day"></i> Bu Günkü Görüşlər
                </h5>
                <a href="{{ route('doctor.appointments') }}" class="btn btn-sm btn-outline-primary">
                    Hamısını gör
                </a>
            </div>

            @if($todayAppointments->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-calendar-x fs-1"></i>
                    <p class="mt-2">Bu gün görüş yoxdur.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                        <tr>
                            <th>Pasiyent</th>
                            <th>Vaxt</th>
                            <th>Qeyd</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($todayAppointments as $appointment)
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
                                <td>{{ substr($appointment->timeSlot->start_time, 0, 5) }}</td>
                                <td>{{ $appointment->notes ?? '—' }}</td>
                                <td>
                                        <span class="badge bg-{{ $status['color'] }}">
                                            {{ $status['label'] }}
                                        </span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
