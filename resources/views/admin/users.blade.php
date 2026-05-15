@extends('layouts.app')

@section('title', 'İstifadəçilər')

@section('content')
    <h4 class="mb-4"><i class="bi bi-people"></i> İstifadəçilər</h4>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                    <tr>
                        <th>Ad</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Qeydiyyat Tarixi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        @php
                            $role = match($user->role) {
                                'admin'   => ['label' => 'Admin',    'color' => 'danger'],
                                'doctor'  => ['label' => 'Həkim',    'color' => 'primary'],
                                'patient' => ['label' => 'Pasiyent', 'color' => 'success'],
                                default   => ['label' => 'Naməlum',  'color' => 'secondary'],
                            };
                        @endphp
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                    <span class="badge bg-{{ $role['color'] }}">
                                        {{ $role['label'] }}
                                    </span>
                            </td>
                            <td>{{ $user->created_at->format('d.m.Y') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
