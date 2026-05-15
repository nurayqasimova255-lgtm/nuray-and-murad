<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    // Həkim ana səhifəsi
    public function dashboard()
    {
        $doctor = Auth::user()->doctor;

        $pendingCount = Appointment::where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->count();

        $todayAppointments = Appointment::where('doctor_id', $doctor->id)
            ->whereHas('timeSlot', function ($q) {
                $q->whereDate('date', today());
            })
            ->with(['patient', 'timeSlot'])
            ->get();

        return view('doctor.dashboard', compact('doctor', 'pendingCount', 'todayAppointments'));
    }

    // Vaxt slotları səhifəsi
    public function slots()
    {
        $doctor = Auth::user()->doctor;

        $slots = TimeSlot::where('doctor_id', $doctor->id)
            ->where('date', '>=', today())
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('doctor.slots', compact('slots'));
    }

    // Yeni vaxt slotu yarat
    public function storeSlot(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $doctor = Auth::user()->doctor;

        $exists = TimeSlot::where('doctor_id', $doctor->id)
            ->where('date', $request->date)
            ->where('start_time', $request->start_time)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Bu vaxt slotu artıq mövcuddur.');
        }

        TimeSlot::create([
            'doctor_id' => $doctor->id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return back()->with('success', 'Vaxt slotu uğurla əlavə edildi.');
    }

    // Vaxt slotunu sil
    public function deleteSlot(TimeSlot $slot)
    {
        $doctor = Auth::user()->doctor;

        if ($slot->doctor_id !== $doctor->id) {
            abort(403);
        }

        if ($slot->is_booked) {
            return back()->with('error', 'Bronlanmış slotu silmək olmaz.');
        }

        $slot->delete();

        return back()->with('success', 'Vaxt slotu silindi.');
    }

    // Bronlar səhifəsi
    public function appointments()
    {
        $doctor = Auth::user()->doctor;

        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->with(['patient', 'timeSlot'])
            ->latest()
            ->get();

        return view('doctor.appointments', compact('appointments'));
    }

    // Bronu təsdiq et
    public function confirm(Appointment $appointment)
    {
        $doctor = Auth::user()->doctor;

        if ($appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        $appointment->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        return back()->with('success', 'Bron təsdiq edildi.');
    }

    // Bronu rədd et
    public function reject(Appointment $appointment)
    {
        $doctor = Auth::user()->doctor;

        if ($appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        $appointment->update([
            'status' => 'rejected',
            'rejected_at' => now(),
        ]);

        $appointment->timeSlot->update(['is_booked' => false]);

        return back()->with('success', 'Bron rədd edildi.');
    }
}
