@extends('layouts.app')

@section('content')

    <h3>Edit Appointment</h3>

    <form method="POST" action="{{ route('appointments.update', $appointment->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending" {{ $appointment->status=='pending'?'selected':'' }}>Pending</option>
                <option value="approved" {{ $appointment->status=='approved'?'selected':'' }}>Approved</option>
                <option value="rejected" {{ $appointment->status=='rejected'?'selected':'' }}>Rejected</option>
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>

@endsection
