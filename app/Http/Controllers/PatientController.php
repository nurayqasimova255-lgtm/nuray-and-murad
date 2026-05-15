<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    // Pasiyent ana səhifəsi
    public function dashboard()
    {
        $appointments = Appointment::where('patient_id', Auth::id())
            ->with(['doctor.user', 'timeSlot'])
            ->latest()
            ->take(5)
            ->get();

        return view('patient.dashboard', compact('appointments'));
    }

    // Həkimlər siyahısı
    public function doctors()
    {
        $doctors = Doctor::where('is_active', true)
            ->with('user')
            ->get();

        return view('patient.doctors', compact('doctors'));
    }

    // Bron səhifəsi
    public function book(Doctor $doctor)
    {
        $slots = TimeSlot::where('doctor_id', $doctor->id)
            ->where('is_booked', false)
            ->where('date', '>=', today())
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('patient.book', compact('doctor', 'slots'));
    }

    // Bron yarat
    public function store(Request $request, Doctor $doctor)
    {
        $request->validate([
            'time_slot_id' => 'required|exists:time_slots,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $slot = TimeSlot::findOrFail($request->time_slot_id);

        if ($slot->is_booked) {
            return back()->with('error', 'Bu slot artıq bronlanıb.');
        }

        Appointment::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $doctor->id,
            'time_slot_id' => $slot->id,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        $slot->update(['is_booked' => true]);

        return redirect()->route('patient.appointments')
            ->with('success', 'Bronunuz uğurla yaradıldı! Həkimin təsdiqini gözləyin.');
    }

    // Pasiyentin bronları
    public function appointments()
    {
        $appointments = Appointment::where('patient_id', Auth::id())
            ->with(['doctor.user', 'timeSlot'])
            ->latest()
            ->get();

        return view('patient.appointments', compact('appointments'));
    }

    // Bronu ləğv et
    public function cancel(Appointment $appointment)
    {
        if ($appointment->patient_id !== Auth::id()) {
            abort(403);
        }

        $appointment->timeSlot->update(['is_booked' => false]);
        $appointment->update(['status' => 'cancelled']);

        return back()->with('success', 'Bron ləğv edildi.');
    }
}
