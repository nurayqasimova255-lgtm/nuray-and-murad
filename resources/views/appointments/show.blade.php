@extends('layouts.app')

@section('content')

    <h3>Appointment Detail</h3>

    <ul class="list-group">
        <li class="list-group-item">Patient: {{ $appointment->patient->name }}</li>
        <li class="list-group-item">Doctor: {{ $appointment->doctor->name }}</li>
        <li class="list-group-item">Date: {{ $appointment->date }}</li>
        <li class="list-group-item">Time: {{ $appointment->time }}</li>
        <li class="list-group-item">Status: {{ $appointment->status }}</li>
    </ul>

@endsection
