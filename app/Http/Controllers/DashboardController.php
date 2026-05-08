<?php

namespace App\Http\Controllers;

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
        return view('dashboard.staff', compact('user'));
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