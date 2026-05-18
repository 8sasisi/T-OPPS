<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\PatientProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientProfileController extends Controller
{
    /**
     * Show the patient information registration form.
     */
    public function create(): View
    {
        return view('patient.profile.create');
    }

    /**
     * Handle the storage and validation of patient registration data.
     */
    public function store(Request $request): RedirectResponse
    {
        $administrativeAreas = config('tanzania.administrative_areas', []);
        $regions = array_keys($administrativeAreas);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'age' => ['required', 'string'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'phone_number' => ['required', 'string', 'regex:/^\+255-7[0-9]{8}$/'],
            'educational_level' => ['required', 'string'],
            'country' => ['required', 'string'],
            'religion' => ['required', 'string'],
            'tribe' => ['nullable', 'string', 'max:255'],
            'marital_status' => ['required', Rule::in(['single', 'married', 'divorced', 'widowed', 'separated'])],
            'occupation' => ['required', 'string'],
            'veo' => ['nullable', 'string', 'max:255'],
            'region' => ['required', 'string', Rule::in($regions)],
            'lga' => ['required', 'string'],
            'residence' => ['required', 'string', 'max:500'],
            'next_of_kin_name' => ['required', 'string', 'max:255'],
            'next_of_kin_phone' => ['required', 'string', 'regex:/^\+255-7[0-9]{8}$/'],
            'next_of_kin_relationship' => ['required', 'string', 'max:255'],
        ], [
            'phone_number.regex' => 'The phone number must follow the format +255-7********.',
            'next_of_kin_phone.regex' => 'The next of kin phone number must follow the format +255-7********.',
            'region.in' => 'Please select a valid Tanzania region from the list.',
        ]);

        $council = $this->canonicalCouncilName($validated['lga'], $administrativeAreas[$validated['region']] ?? []);

        if (! $council) {
            return back()
                ->withErrors([
                    'lga' => 'Please select a valid council or district that belongs to the selected Tanzania region.',
                ])
                ->withInput();
        }

        $validated['lga'] = $council;

        $user = Auth::user();

        if ($user->patientProfile()->exists()) {
            return redirect()->route('patient.dashboard')
                ->with('error', 'You have already completed your patient profile.');
        }

        $user->patientProfile()->create($validated);

        return redirect()->route('patient.dashboard')
            ->with('success', 'Patient registration completed successfully! Your data is encrypted and secure.');
    }

    private function canonicalCouncilName(string $submittedCouncil, array $validCouncils): ?string
    {
        $submitted = $this->normalizeAreaName($submittedCouncil);

        foreach ($validCouncils as $council) {
            $canonical = $this->normalizeAreaName($council);
            $alias = $council;

            foreach ([' District', ' Municipal', ' City', ' Town'] as $suffix) {
                $alias = Str::replaceLast($suffix, '', $alias);
            }

            $alias = $this->normalizeAreaName($alias);

            if (in_array($submitted, array_unique([$canonical, $alias]), true)) {
                return $council;
            }
        }

        return null;
    }

    private function normalizeAreaName(string $value): string
    {
        return Str::of($value)
            ->trim()
            ->lower()
            ->replaceMatches('/\s+/', ' ')
            ->toString();
    }
}
