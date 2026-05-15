@extends('layouts.app')

@section('title', 'Bronlar')

@section('content')
    <h4 class="mb-4"><i class="bi bi-calendar2-week"></i> Bronlar</h4>

    <div class="card">
        <div class="card-body">
            @if($appointments->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-calendar-x fs-1"></i>
                    <p class="mt-2">Hələ bron yoxdur.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                        <tr>
                            <th>Pasiyent</th>
                            <th>Tarix</th>
                            <th>Vaxt</th>
                            <th>Qeyd</th>
                            <th>Status</th>
                            <th>Əməliyyat</th>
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
                                <td>{{ $appointment->patient->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->timeSlot->date)->format('d.m.Y') }}</td>
                                <td>{{ substr($appointment->timeSlot->start_time, 0, 5) }}</td>
                                <td>{{ $appointment->notes ?? '—' }}</td>
                                <td>
                                        <span class="badge bg-{{ $status['color'] }}">
                                            {{ $status['label'] }}
                                        </span>
                                </td>
                                <td>
                                    @if($appointment->status === 'pending')
                                        <div class="d-flex gap-2">
                                            <form method="POST"
                                                  action="{{ route('doctor.appointments.confirm', $appointment->id) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-check"></i> Təsdiq
                                                </button>
                                            </form>
                                            <form method="POST"
                                                  action="{{ route('doctor.appointments.reject', $appointment->id) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Bronu rədd etmək istəyirsiniz?')">
                                                    <i class="bi bi-x"></i> Rədd
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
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
