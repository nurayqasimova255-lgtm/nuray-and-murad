<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Admin ana səhifəsi
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_doctors' => Doctor::count(),
            'total_appointments' => Appointment::count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmed')->count(),
            'rejected_appointments' => Appointment::where('status', 'rejected')->count(),
        ];

        $recentAppointments = Appointment::with(['patient', 'doctor.user', 'timeSlot'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAppointments'));
    }

    // Həkimlər siyahısı
    public function doctors()
    {
        $doctors = Doctor::with('user')->get();
        $users = User::where('role', 'patient')->get();

        return view('admin.doctors', compact('doctors', 'users'));
    }

    // Yeni həkim əlavə et
    public function storeDoctor(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'specialty' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->update(['role' => 'doctor']);

        Doctor::create([
            'user_id' => $request->user_id,
            'specialty' => $request->specialty,
            'phone' => $request->phone,
            'bio' => $request->bio,
        ]);

        return back()->with('success', 'Həkim uğurla əlavə edildi.');
    }

    // Həkimi sil
    public function deleteDoctor(Doctor $doctor)
    {
        $doctor->user->update(['role' => 'patient']);
        $doctor->delete();

        return back()->with('success', 'Həkim silindi və istifadəçi pasiyent roluna qaytarıldı.');
    }

    // Bütün bronlar
    public function appointments()
    {
        $appointments = Appointment::with(['patient', 'doctor.user', 'timeSlot'])
            ->latest()
            ->get();

        return view('admin.appointments', compact('appointments'));
    }

    // Bütün istifadəçilər
    public function users()
    {
        $users = User::with('doctor')->latest()->get();

        return view('admin.users', compact('users'));
    }
}
