<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;

class PatientMedicalRecordController extends Controller
{
    public function index(Request $request): Renderable
    {
        $recordsQuery = MedicalRecord::with('staff')
            ->where('user_id', auth()->id());

        if ($category = $request->query('category')) {
            $recordsQuery->where('type', $category);
        }

        $records = $recordsQuery->orderBy('created_at', 'desc')->paginate(10);

        return view('patient.medical-records.index', compact('records'));
    }

    public function labResults(Request $request): Renderable
    {
        $records = MedicalRecord::with('staff')
            ->where('user_id', auth()->id())
            ->where('type', 'lab')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('patient.medical-records.lab-results', compact('records'));
    }

    public function prescriptions(Request $request): Renderable
    {
        $records = MedicalRecord::with('staff')
            ->where('user_id', auth()->id())
            ->where('type', 'prescription')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('patient.medical-records.prescriptions', compact('records'));
    }

    public function show(MedicalRecord $medicalRecord): Renderable
    {
        $medicalRecord->load('staff');

        abort_if(
            $medicalRecord->user_id !== auth()->id(),
            403,
            'You are not authorised to view this record.'
        );

        return view('patient.medical-records.show', compact('medicalRecord'));
    }
}
