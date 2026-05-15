@extends('layouts.app')

@section('title', 'Vaxt Slotları')

@section('content')
    <h4 class="mb-4"><i class="bi bi-clock"></i> Vaxt Slotları</h4>

    <div class="row">
        {{-- Yeni slot əlavə et --}}
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-plus-circle"></i> Yeni Slot
                    </h5>
                    <form method="POST" action="{{ route('doctor.slots.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Tarix</label>
                            <input type="date"
                                   name="date"
                                   class="form-control @error('date') is-invalid @enderror"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('date') }}"
                                   required>
                            @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Başlama Vaxtı</label>
                            <input type="time"
                                   name="start_time"
                                   class="form-control @error('start_time') is-invalid @enderror"
                                   value="{{ old('start_time') }}"
                                   required>
                            @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bitmə Vaxtı</label>
                            <input type="time"
                                   name="end_time"
                                   class="form-control @error('end_time') is-invalid @enderror"
                                   value="{{ old('end_time') }}"
                                   required>
                            @error('end_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus"></i> Əlavə Et
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Mövcud slotlar --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-list-ul"></i> Mövcud Slotlar
                    </h5>

                    @if($slots->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-clock fs-1"></i>
                            <p class="mt-2">Hələ vaxt slotu əlavə etməmisiniz.</p>
                        </div>
                    @else
                        @foreach($slots->groupBy('date') as $date => $dateSlots)
                            <div class="mb-3">
                                <p class="fw-bold text-primary mb-2">
                                    <i class="bi bi-calendar3"></i>
                                    {{ \Carbon\Carbon::parse($date)->format('d.m.Y') }}
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($dateSlots as $slot)
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="badge {{ $slot->is_booked ? 'bg-danger' : 'bg-success' }} p-2">
                                                {{ substr($slot->start_time, 0, 5) }} -
                                                {{ substr($slot->end_time, 0, 5) }}
                                                {{ $slot->is_booked ? '🔒' : '✓' }}
                                            </span>
                                            @if(!$slot->is_booked)
                                                <form method="POST"
                                                      action="{{ route('doctor.slots.delete', $slot->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('Slotu silmək istəyirsiniz?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
