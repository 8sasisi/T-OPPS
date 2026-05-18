<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class VaccinationHistoryController extends Controller
{
    public function index(Request $request): Renderable
    {
        $vaccinations = MedicalRecord::with('staff')
            ->where('user_id', auth()->id())
            ->where('type', 'vaccine')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('patient.vaccinations.index', compact('vaccinations'));
    }

    public function show(MedicalRecord $vaccination): Renderable
    {
        $vaccination->load('staff');

        abort_if(
            $vaccination->user_id !== auth()->id(),
            403,
            'You are not authorised to view this record.'
        );

        return view('patient.vaccinations.show', compact('vaccination'));
    }
}
