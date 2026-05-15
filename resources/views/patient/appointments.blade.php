@extends('layouts.app')

@section('title', 'Bronlarım')

@section('content')
    <h4 class="mb-4"><i class="bi bi-calendar-check"></i> Bronlarım</h4>

    <div class="card">
        <div class="card-body">
            @if($appointments->isEmpty())
                <div class="text-center py-5 text-muted">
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
                                <td>{{ $appointment->doctor->user->name }}</td>
                                <td>{{ $appointment->doctor->specialty }}</td>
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
                                        <form method="POST"
                                              action="{{ route('patient.appointments.cancel', $appointment->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Bronu ləğv etmək istəyirsiniz?')">
                                                <i class="bi bi-x-circle"></i> Ləğv et
                                            </button>
                                        </form>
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
