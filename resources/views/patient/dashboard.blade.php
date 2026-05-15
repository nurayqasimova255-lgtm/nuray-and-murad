@extends('layouts.app')

@section('title', 'Ana Səhifə')

@section('content')
    <h4 class="mb-4">
        <i class="bi bi-house"></i>
        Xoş gəlmisiniz, {{ auth()->user()->name }}!
    </h4>

    {{-- Statistika kartları --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #1a73e8, #0d47a1);">
                <i class="bi bi-calendar-check fs-2"></i>
                <h3 class="mt-2">{{ $appointments->count() }}</h3>
                <p class="mb-0">Son Bronlar</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                <i class="bi bi-hourglass-split fs-2"></i>
                <h3 class="mt-2">{{ $appointments->where('status', 'pending')->count() }}</h3>
                <p class="mb-0">Gözləyən</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
                <i class="bi bi-check-circle fs-2"></i>
                <h3 class="mt-2">{{ $appointments->where('status', 'confirmed')->count() }}</h3>
                <p class="mb-0">Təsdiqlənmiş</p>
            </div>
        </div>
    </div>

    {{-- Son bronlar --}}
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history"></i> Son Bronlarım
                </h5>
                <a href="{{ route('patient.appointments') }}" class="btn btn-sm btn-outline-primary">
                    Hamısını gör
                </a>
            </div>

            @if($appointments->isEmpty())
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-calendar-x fs-1"></i>
                    <p class="mt-2">Hələ bron etməmisiniz.</p>
                    <a href="{{ route('patient.doctors') }}" class="btn btn-primary">
                        Həkim tap
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                        <tr>
                            <th>Həkim</th>
                            <th>İxtisas</th>
                            <th>Tarix</th>
                            <th>Vaxt</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($appointments as $appointment)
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
                                <td>{{ $appointment->doctor->user->name }}</td>
                                <td>{{ $appointment->doctor->specialty }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->timeSlot->date)->format('d.m.Y') }}</td>
                                <td>{{ substr($appointment->timeSlot->start_time, 0, 5) }}</td>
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
