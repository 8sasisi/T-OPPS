<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    /**
     * Show the form for booking a new appointment.
     */
    public function create(): View
    {
        // Bookable services as defined in md.md Objective #3
        $services = [
            'Consultation Services',
            'Specialist Clinics',
            'Diagnostic and Imaging Services',
            'Chronic Disease Management Clinics',
            'Maternal and Child Health Services',
            'Procedural and Pre-Surgical Services',
            'Referral Coordination Services',
        ];

        return view('patient.appointments.create', compact('services'));
    }

    /**
     * Store a newly created appointment in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_type'    => ['required', 'string'],
            'preferred_date'  => ['required', 'date', 'after:today'],
            'preferred_time'  => ['required', 'string'],
            'reason'          => ['nullable', 'string', 'max:1000'],
            'facility_name'   => ['nullable', 'string'],
            'facility_region' => ['nullable', 'string'],
        ]);

        // Enforce exclusion of basic screening from booking as per md.md
        $excludedKeywords = ['screening', 'routine measurement', 'basic checkup'];
        foreach ($excludedKeywords as $keyword) {
            if (stripos($validated['service_type'], $keyword) !== false) {
                return back()->withErrors([
                    'service_type' => 'Basic screening and routine measurements are available as walk-in services and cannot be booked online.'
                ])->withInput();
            }
        }

        $appointment = new Appointment([
            'service_type'   => $validated['service_type'],
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'reason'         => $validated['reason'] ?? null,
            'facility_name'    => $validated['facility_name'] ?? null,
            'facility_region'  => $validated['facility_region'] ?? null,
        ]);
        $appointment->user_id = Auth::id();
        $appointment->status = 'pending';

        $this->saveWithUniqueQueueNumber($appointment);

        return redirect()->route('patient.appointments.index')
            ->with('success', 'Appointment request submitted! Your appointment ID is ' . $appointment->queue_number);
    }

    /**
     * Display the list of patient appointments.
     */
    public function index(): View
    {
        $appointments = Auth::user()->appointments()
            ->orderBy('preferred_date', 'asc')->get();
        return view('patient.appointments.index', compact('appointments'));
    }

    /**
     * Remove the specified appointment from storage.
     */
    public function destroy(Appointment $appointment): RedirectResponse
    {
        // Ensure the appointment belongs to the authenticated user
        if ($appointment->user_id !== Auth::id()) {
            return redirect()->route('patient.dashboard')
                ->with('error', 'Unauthorized action.');
        }

        $appointment->delete();

        return redirect()->route('patient.appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

    private function saveWithUniqueQueueNumber(Appointment $appointment): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                $appointment->queue_number = Appointment::generateQueueNumber();
                $appointment->save();

                return;
            } catch (QueryException $exception) {
                if (! $this->isDuplicateQueueNumberException($exception) || $attempt === 4) {
                    throw $exception;
                }
            }
        }
    }

    private function isDuplicateQueueNumberException(QueryException $exception): bool
    {
        return ($exception->errorInfo[1] ?? null) === 1062
            && str_contains($exception->getMessage(), 'appointments_queue_number_unique');
    }
}
