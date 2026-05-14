<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RecordController extends Controller
{
    /**
     * Display all medical records categorized by type.
     */
    public function index(): View
    {
        $records = MedicalRecord::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('type');

        return view('patient.records.index', compact('records'));
    }

    public function show(MedicalRecord $record): View
    {
        abort_if($record->user_id !== Auth::id(), 403, 'Unauthorized access to medical record.');

        return view('patient.records.show', compact('record'));
    }
}