<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    // Bron detalları
    public function show(Appointment $appointment)
    {
        // Yalnız öz bronuna baxa bilər
        if (Auth::user()->isPatient() && $appointment->patient_id !== Auth::id()) {
            abort(403);
        }

        // Həkim yalnız öz bronlarına baxa bilər
        if (Auth::user()->isDoctor() && $appointment->doctor_id !== Auth::user()->doctor->id) {
            abort(403);
        }

        $appointment->load(['patient', 'doctor.user', 'timeSlot']);

        return view('appointments.show', compact('appointment'));
    }

    // Bron statusu — rəngli badge üçün
    public static function statusLabel(string $status): array
    {
        return match($status) {
            'pending'   => ['label' => 'Gözləyir',   'color' => 'warning'],
            'confirmed' => ['label' => 'Təsdiqləndi', 'color' => 'success'],
            'rejected'  => ['label' => 'Rədd edildi', 'color' => 'danger'],
            'cancelled' => ['label' => 'Ləğv edildi', 'color' => 'secondary'],
            default     => ['label' => 'Naməlum',     'color' => 'dark'],
        };
    }
}
