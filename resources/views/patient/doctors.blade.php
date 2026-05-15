@extends('layouts.app')

@section('title', 'Həkimlər')

@section('content')
    <h4 class="mb-4"><i class="bi bi-person-badge"></i> Həkimlər</h4>

    <div class="row">
        @forelse($doctors as $doctor)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                 style="width: 50px; height: 50px; font-size: 1.2rem;">
                                {{ strtoupper(substr($doctor->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $doctor->user->name }}</h6>
                                <small class="text-muted">{{ $doctor->specialty }}</small>
                            </div>
                        </div>

                        @if($doctor->bio)
                            <p class="text-muted small">{{ Str::limit($doctor->bio, 100) }}</p>
                        @endif

                        @if($doctor->phone)
                            <p class="small mb-2">
                                <i class="bi bi-telephone"></i> {{ $doctor->phone }}
                            </p>
                        @endif

                        <a href="{{ route('patient.book', $doctor->id) }}"
                           class="btn btn-primary w-100">
                            <i class="bi bi-calendar-plus"></i> Bron Et
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-person-x fs-1"></i>
                <p class="mt-2">Həkim tapılmadı.</p>
            </div>
        @endforelse
    </div>
@endsection
