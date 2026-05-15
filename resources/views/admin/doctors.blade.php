@extends('layouts.app')

@section('title', 'Həkimlər')

@section('content')
    <h4 class="mb-4"><i class="bi bi-person-badge"></i> Həkimlər</h4>

    <div class="row">
        {{-- Yeni həkim əlavə et --}}
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-plus-circle"></i> Yeni Həkim
                    </h5>
                    <form method="POST" action="{{ route('admin.doctors.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">İstifadəçi Seçin</label>
                            <select name="user_id"
                                    class="form-select @error('user_id') is-invalid @enderror"
                                    required>
                                <option value="">— Seçin —</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">İxtisas</label>
                            <input type="text"
                                   name="specialty"
                                   class="form-control @error('specialty') is-invalid @enderror"
                                   placeholder="Kardiologiya"
                                   value="{{ old('specialty') }}"
                                   required>
                            @error('specialty')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Telefon</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   placeholder="+994 50 000 00 00"
                                   value="{{ old('phone') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea name="bio"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Həkim haqqında qısa məlumat...">{{ old('bio') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus"></i> Əlavə Et
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Həkimlər siyahısı --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-list-ul"></i> Həkimlər Siyahısı
                    </h5>
                    @if($doctors->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-person-x fs-1"></i>
                            <p class="mt-2">Hələ həkim əlavə edilməyib.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                <tr>
                                    <th>Ad</th>
                                    <th>Email</th>
                                    <th>İxtisas</th>
                                    <th>Telefon</th>
                                    <th>Əməliyyat</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($doctors as $doctor)
                                    <tr>
                                        <td>{{ $doctor->user->name }}</td>
                                        <td>{{ $doctor->user->email }}</td>
                                        <td>{{ $doctor->specialty }}</td>
                                        <td>{{ $doctor->phone ?? '—' }}</td>
                                        <td>
                                            <form method="POST"
                                                  action="{{ route('admin.doctors.delete', $doctor->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Həkimi silmək istəyirsiniz?')">
                                                    <i class="bi bi-trash"></i> Sil
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
