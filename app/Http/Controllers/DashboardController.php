<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\PatientProfile;
use App\Models\User;

class DashboardController extends Controller
{
    public function patient()
    {
        $user = auth()->user();
        $patient = $user->patient;
        return view('dashboard.patient', compact('user', 'patient'));
    }

    public function staff()
    {
        $user = auth()->user();

        $appointments = Appointment::with('user')
            ->orderBy('preferred_date', 'asc')
            ->take(8)
            ->get()
            ->map(function (Appointment $appointment) {
                return [
                    'time' => $appointment->preferred_time ?: 'TBA',
                    'patient' => $appointment->user?->name ?? 'Unknown',
                    'service' => $appointment->service_type ? ucwords(str_replace(['_', '-'], ' ', $appointment->service_type)) : 'General Service',
                    'status' => ucfirst($appointment->status ?: 'Pending'),
                    'action' => match (strtolower($appointment->status ?? 'pending')) {
                        'confirmed' => 'Check-in',
                        'waiting' => 'View',
                        'in progress' => 'Complete',
                        'completed' => 'Done',
                        'cancelled' => 'Reschedule',
                        default => 'View',
                    },
                ];
            });

        $patients = User::with('patient')
            ->where('role', 'patient')
            ->latest('created_at')
            ->take(6)
            ->get();

        $pendingProfiles = PatientProfile::with('user')
            ->latest()
            ->take(5)
            ->get();

        $recordTotals = MedicalRecord::selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();

        $activities = collect();

        Appointment::latest('updated_at')->take(2)->get()->each(function (Appointment $appointment) use ($activities) {
            $activities->push([
                'time' => $appointment->updated_at?->format('h:i A') ?: now()->format('h:i A'),
                'icon' => 'fa-calendar-check',
                'text' => "Appointment for {$appointment->user?->name} updated to {$appointment->status}.",
                'link' => 'Review',
            ]);
        });

        MedicalRecord::latest('created_at')->take(2)->get()->each(function (MedicalRecord $record) use ($activities) {
            $activities->push([
                'time' => $record->created_at?->format('h:i A') ?: now()->format('h:i A'),
                'icon' => $record->type === 'lab' ? 'fa-vial' : 'fa-prescription-bottle-alt',
                'text' => "New {$record->type} record for {$record->patient?->name} added.",
                'link' => 'Open',
            ]);
        });

        PatientProfile::latest()->take(1)->get()->each(function (PatientProfile $profile) use ($activities) {
            $activities->push([
                'time' => $profile->created_at?->format('h:i A') ?: now()->format('h:i A'),
                'icon' => 'fa-user-plus',
                'text' => "New patient profile submitted for {$profile->user?->name}",
                'link' => 'Approve',
            ]);
        });

        return view('dashboard.staff', compact(
            'user',
            'appointments',
            'patients',
            'pendingProfiles',
            'recordTotals',
            'activities'
        ));
    }

    public function admin()
    {
        $stats = [
            'total_users' => User::count(),
            'total_patients' => User::where('role', 'patient')->count(),
            'total_staff' => User::where('role', 'staff')->count(),
        ];
        return view('dashboard.admin', compact('stats'));
    }
}