<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): Renderable
    {
        $user = $request->user();
        $isPatient = $user->role === 'patient';
        $profileComplete = $user->patientProfile()->exists();

        $notifications = collect([
            [
                'title' => 'Welcome to T-OPPS',
                'message' => 'Your account is active. You can now manage appointments, records, and health education from your portal.',
                'type' => 'system',
                'icon' => 'fa-circle-info',
                'is_unread' => true,
                'time' => 'Today',
            ],
            [
                'title' => $profileComplete ? 'Patient profile completed' : 'Complete your patient profile',
                'message' => $profileComplete
                    ? 'Your patient registration details are saved securely.'
                    : 'Please complete your patient profile so the care team can prepare your registration details.',
                'type' => $profileComplete ? 'success' : 'warning',
                'icon' => $profileComplete ? 'fa-check-circle' : 'fa-triangle-exclamation',
                'is_unread' => ! $profileComplete,
                'time' => 'Recent',
                'action_label' => $isPatient && ! $profileComplete ? 'Complete Profile' : null,
                'action_route' => $isPatient && ! $profileComplete ? route('patient.profile.create') : null,
            ],
            [
                'title' => 'Appointment reminders',
                'message' => 'Appointment confirmations and queue updates will appear here when you book a service.',
                'type' => 'appointment',
                'icon' => 'fa-calendar-check',
                'is_unread' => true,
                'time' => 'Recent',
                'action_label' => $isPatient ? 'Book Appointment' : null,
                'action_route' => $isPatient ? route('patient.appointments.create') : null,
            ],
            [
                'title' => 'Medical records updates',
                'message' => 'New lab results, prescriptions, and vaccination records will be shown here once uploaded.',
                'type' => 'records',
                'icon' => 'fa-file-medical',
                'is_unread' => false,
                'time' => 'This week',
                'action_label' => $isPatient ? 'View Records' : null,
                'action_route' => $isPatient ? route('patient.medical-records.index') : null,
            ],
        ]);

        return view('notifications.index', [
            'notifications' => $notifications,
            'unreadCount' => $notifications->where('is_unread', true)->count(),
        ]);
    }
}
