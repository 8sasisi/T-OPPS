<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;

class HealthEducationController extends Controller
{
    public function index(): Renderable
    {
        $articles = [];

        return view('patient.education.index', compact('articles'));
    }
}
