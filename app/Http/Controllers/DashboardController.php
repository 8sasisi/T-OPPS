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

    protected function buildReceptionistDashboard()
    {
        $user = auth()->user();

        $allAppointments = Appointment::with('user')->get();
        $todayDate = now()->format('Y-m-d');
        $todayAppointments = $allAppointments
            ->filter(fn (Appointment $appointment) => $appointment->preferred_date === $todayDate)
            ->sortBy('preferred_time')
            ->take(8)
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

        $checkedInCount = $todayAppointments->where('status', 'Confirmed')->count();
        $waitingCount = $todayAppointments->where('status', 'Waiting')->count();
        $todayAppointmentCount = $todayAppointments->count();

        $patients = User::with('patient')
            ->where('role', 'patient')
            ->latest('created_at')
            ->take(6)
            ->get();

        $pendingProfiles = PatientProfile::with('user')
            ->latest()
            ->take(5)
            ->get();

        $pendingPreRegistrationCount = $pendingProfiles->count();

        $queue = $allAppointments
            ->whereIn('status', ['waiting', 'confirmed', 'pending'])
            ->sortBy('preferred_time')
            ->take(5)
            ->values()
            ->map(function (Appointment $appointment, $index) {
                $type = 'BOOK';
                if (str_contains(strtolower($appointment->service_type ?? ''), 'emerg')) {
                    $type = 'EMERG';
                } elseif (strtolower($appointment->status ?? '') === 'waiting') {
                    $type = 'WALK';
                }

                return [
                    'number' => $index + 1,
                    'type' => $type,
                    'patient' => $appointment->user?->name ?? 'Unknown',
                    'status' => ucfirst($appointment->status ?: 'Waiting'),
                ];
            });

        $appointments = $todayAppointments;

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

        // Additional variables for the view
        $checkedInTodayChange = 0; // We don't have yesterday's data
        $avgWaitTime = 0; // We don't have wait time data
        $urgentReviews = 0; // We don't have urgent reviews data

        // Breakdown of today's appointments by status for the Today Snapshot section
        $completedCount = $todayAppointments->where('status', 'completed')->count();
        $inProgressCount = $todayAppointments->where('status', 'in progress')->count();
        $cancelledCount = $todayAppointments->where('status', 'cancelled')->count();
        $bookedCount = $todayAppointments->where('status', 'booked')->count();
        // Note: $pendingPreRegistrationCount is already set above

        // Facility Status data
        $patientCount = User::where('role', 'patient')->count();
        $patientCapacity = 60; // Default capacity, should be made configurable
        $doctorsCount = User::where('role', 'doctor')->count();
        $nursesCount = User::where('role', 'nurse')->count();

        return view('dashboard.receptionist', compact(
            'user',
            'appointments',
            'patients',
            'pendingProfiles',
            'queue',
            'recordTotals',
            'activities',
            'checkedInCount',
            'waitingCount',
            'todayAppointmentCount',
            'pendingPreRegistrationCount',
            'checkedInTodayChange',
            'avgWaitTime',
            'urgentReviews',
            'completedCount',
            'inProgressCount',
            'cancelledCount',
            'bookedCount',
            'patientCount',
            'patientCapacity',
            'doctorsCount',
            'nursesCount'
        ));
    }

    public function receptionist()
    {
        return $this->buildReceptionistDashboard();
    }

    public function receptionistAppointments()
    {
        $user = auth()->user();

        $appointments = Appointment::with('user')
            ->latest('created_at')
            ->get()
            ->map(function (Appointment $appointment) {
                $status = strtolower($appointment->status ?: 'pending');

                return [
                    'date' => $appointment->preferred_date ?: 'TBA',
                    'time' => $appointment->preferred_time ?: 'TBA',
                    'patient' => $appointment->user?->name ?? 'Unknown',
                    'service' => $appointment->service_type ? ucwords(str_replace(['_', '-'], ' ', $appointment->service_type)) : 'General Service',
                    'status' => ucfirst(str_replace(['_', '-'], ' ', $status)),
                    'status_key' => $status,
                ];
            });

        $appointmentGroups = [
            'pending' => [
                'label' => 'Pending',
                'description' => 'List for unconfirmed appointments',
                'appointments' => $appointments
                    ->whereIn('status_key', ['pending', 'unconfirmed', 'waiting'])
                    ->values(),
            ],
            'accepted' => [
                'label' => 'Accepted',
                'description' => 'List for accepted appointments',
                'appointments' => $appointments
                    ->whereIn('status_key', ['accepted', 'confirmed'])
                    ->values(),
            ],
            'completed' => [
                'label' => 'Completed',
                'description' => 'List for completed appointments',
                'appointments' => $appointments
                    ->where('status_key', 'completed')
                    ->values(),
            ],
            'cancelled' => [
                'label' => 'Cancelled',
                'description' => 'List for cancelled appointments',
                'appointments' => $appointments
                    ->whereIn('status_key', ['cancelled', 'canceled'])
                    ->values(),
            ],
            'all' => [
                'label' => 'All',
                'description' => 'Total list of all appointments',
                'appointments' => $appointments->values(),
            ],
        ];

        $selectedAppointmentStatus = request()->query('status', 'all');

        if (! array_key_exists($selectedAppointmentStatus, $appointmentGroups)) {
            $selectedAppointmentStatus = 'all';
        }

        $selectedAppointmentGroup = $appointmentGroups[$selectedAppointmentStatus];
        $selectedAppointments = $selectedAppointmentGroup['appointments'];

        return view('receptionist.appointments', compact(
            'user',
            'appointmentGroups',
            'selectedAppointmentStatus',
            'selectedAppointmentGroup',
            'selectedAppointments'
        ));
    }

    public function receptionistQueue()
    {
        $user = auth()->user();
        $allAppointments = Appointment::with('user')->get();

        $queue = $allAppointments
            ->whereIn('status', ['waiting', 'confirmed', 'pending'])
            ->sortBy('preferred_time')
            ->take(5)
            ->values()
            ->map(function (Appointment $appointment, $index) {
                $type = 'BOOK';
                if (str_contains(strtolower($appointment->service_type ?? ''), 'emerg')) {
                    $type = 'EMERG';
                } elseif (strtolower($appointment->status ?? '') === 'waiting') {
                    $type = 'WALK';
                }

                return [
                    'number' => $index + 1,
                    'type' => $type,
                    'patient' => $appointment->user?->name ?? 'Unknown',
                    'status' => ucfirst($appointment->status ?: 'Waiting'),
                ];
            });

        return view('receptionist.queue', compact('user', 'queue'));
    }

    public function receptionistPreRegistrations()
    {
        return view('receptionist.pre-registrations', ['user' => auth()->user()]);
    }

    public function receptionistReports()
    {
        return view('receptionist.reports', ['user' => auth()->user()]);
    }

    public function receptionistSettings()
    {
        return view('receptionist.settings', ['user' => auth()->user()]);
    }

    public function admin()
    {
        $stats = [
            'total_users' => User::count(),
            'total_patients' => User::where('role', 'patient')->count(),
            'total_receptionists' => User::where('role', 'receptionist')->count(),
        ];
        return view('dashboard.admin', compact('stats'));
    }
}
