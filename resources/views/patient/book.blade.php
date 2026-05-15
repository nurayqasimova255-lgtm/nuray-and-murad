@extends('layouts.app')

@section('title', 'Bron Et')

@section('content')
    <h4 class="mb-4">
        <i class="bi bi-calendar-plus"></i>
        {{ $doctor->user->name }} — Bron Et
    </h4>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width: 70px; height: 70px; font-size: 1.8rem;">
                        {{ strtoupper(substr($doctor->user->name, 0, 1)) }}
                    </div>
                    <h5>{{ $doctor->user->name }}</h5>
                    <p class="text-muted">{{ $doctor->specialty }}</p>
                    @if($doctor->bio)
                        <p class="small">{{ $doctor->bio }}</p>
                    @endif
                    @if($doctor->phone)
                        <p class="small">
                            <i class="bi bi-telephone"></i> {{ $doctor->phone }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    @if($slots->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-calendar-x fs-1"></i>
                            <p class="mt-2">Bu həkimin boş vaxt slotu yoxdur.</p>
                            <a href="{{ route('patient.doctors') }}" class="btn btn-outline-primary">
                                Geri qayıt
                            </a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('patient.book.store', $doctor->id) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Vaxt Seçin</label>
                                <div class="row">
                                    @foreach($slots->groupBy('date') as $date => $dateSlots)
                                        <div class="col-12 mb-3">
                                            <p class="text-muted mb-2">
                                                <i class="bi bi-calendar3"></i>
                                                {{ \Carbon\Carbon::parse($date)->format('d.m.Y') }}
                                            </p>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($dateSlots as $slot)
                                                    <div>
                                                        <input type="radio"
                                                               class="btn-check"
                                                               name="time_slot_id"
                                                               id="slot_{{ $slot->id }}"
                                                               value="{{ $slot->id }}"
                                                               required>
                                                        <label class="btn btn-outline-primary btn-sm"
                                                               for="slot_{{ $slot->id }}">
                                                            {{ substr($slot->start_time, 0, 5) }} -
                                                            {{ substr($slot->end_time, 0, 5) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @error('time_slot_id')
                                <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Qeyd (istəyə bağlı)</label>
                                <textarea name="notes"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Şikayətiniz haqqında qısa məlumat...">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle"></i> Bronu Təsdiqlə
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
