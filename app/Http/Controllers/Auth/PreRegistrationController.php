<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PatientProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreRegistrationController extends Controller
{
    public function show()
    {
        return view('auth.pre-registration');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'residence' => 'required|string|max:500',
            'phone_number' => 'required|string|min:10',
            'next_of_kin_name' => 'required|string|max:255',
            'next_of_kin_relationship' => 'required|string',
            'next_of_kin_phone' => 'required|string|min:10',
        ]);

        PatientProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'full_name' => $validated['full_name'],
                'date_of_birth' => $validated['date_of_birth'],
                'residence' => $validated['residence'],
                'phone_number' => $validated['phone_number'],
                'next_of_kin_name' => $validated['next_of_kin_name'],
                'next_of_kin_relationship' => $validated['next_of_kin_relationship'],
                'next_of_kin_phone' => $validated['next_of_kin_phone'],
            ]
        );

        return redirect()->route('dashboard')->with('success', 'Profile completed successfully.');
    }
}
