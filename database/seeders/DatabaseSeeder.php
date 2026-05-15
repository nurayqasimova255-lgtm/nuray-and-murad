<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== ADMİN =====
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mydoctor.az',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // ===== HƏKİMLƏR =====
        $doctorUser1 = User::create([
            'name' => 'Dr. Əli Həsənov',
            'email' => 'ali@mydoctor.az',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        $doctorUser2 = User::create([
            'name' => 'Dr. Leyla Məmmədova',
            'email' => 'leyla@mydoctor.az',
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        $doctor1 = Doctor::create([
            'user_id' => $doctorUser1->id,
            'specialty' => 'Kardiologiya',
            'phone' => '+994 50 111 11 11',
            'bio' => '15 illik təcrübəyə malik kardioloq. Bakı Dövlət Universitetini bitirmişdir.',
            'is_active' => true,
        ]);

        $doctor2 = Doctor::create([
            'user_id' => $doctorUser2->id,
            'specialty' => 'Nevrologiya',
            'phone' => '+994 55 222 22 22',
            'bio' => '10 illik təcrübəyə malik nevroloq. Beynəlxalq sertifikatlara malikdir.',
            'is_active' => true,
        ]);

        // ===== PASİYENTLƏR =====
        $patient1 = User::create([
            'name' => 'Senan Əliyev',
            'email' => 'senan@test.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);

        $patient2 = User::create([
            'name' => 'Nigar Quliyeva',
            'email' => 'nigar@test.com',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);

        // ===== VAXT SLOTLARI =====
        $slots = [
            ['doctor_id' => $doctor1->id, 'date' => now()->addDays(1)->format('Y-m-d'), 'start_time' => '09:00', 'end_time' => '09:30'],
            ['doctor_id' => $doctor1->id, 'date' => now()->addDays(1)->format('Y-m-d'), 'start_time' => '09:30', 'end_time' => '10:00'],
            ['doctor_id' => $doctor1->id, 'date' => now()->addDays(1)->format('Y-m-d'), 'start_time' => '10:00', 'end_time' => '10:30'],
            ['doctor_id' => $doctor1->id, 'date' => now()->addDays(2)->format('Y-m-d'), 'start_time' => '11:00', 'end_time' => '11:30'],
            ['doctor_id' => $doctor2->id, 'date' => now()->addDays(1)->format('Y-m-d'), 'start_time' => '14:00', 'end_time' => '14:30'],
            ['doctor_id' => $doctor2->id, 'date' => now()->addDays(1)->format('Y-m-d'), 'start_time' => '14:30', 'end_time' => '15:00'],
            ['doctor_id' => $doctor2->id, 'date' => now()->addDays(3)->format('Y-m-d'), 'start_time' => '10:00', 'end_time' => '10:30'],
        ];

        foreach ($slots as $slotData) {
            TimeSlot::create($slotData + ['is_booked' => false]);
        }

        // ===== TEST BRONU =====
        $testSlot = TimeSlot::where('doctor_id', $doctor1->id)->first();

        Appointment::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'time_slot_id' => $testSlot->id,
            'status' => 'pending',
            'notes' => 'Döş ağrısı var, 2 gündür davam edir.',
        ]);

        $testSlot->update(['is_booked' => true]);
    }
}
