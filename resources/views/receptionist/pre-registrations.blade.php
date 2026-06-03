@extends('layouts.app')

@section('title', 'Pre-Registrations')

@include('receptionist.partials.styles')

@section('content')
@php
    $registrations = [
        ['name' => 'Faraja Omari', 'facility' => 'Muhimbili National Hospital', 'submitted' => '09:05'],
        ['name' => 'Grace Michael', 'facility' => 'Muhimbili National Hospital', 'submitted' => '08:40'],
        ['name' => 'Hassan Ally', 'facility' => 'Muhimbili National Hospital', 'submitted' => '08:15'],
    ];
@endphp

<div class="topps-page container-fluid px-3 px-xl-4 py-3">
    @include('receptionist.partials.topbar', ['title' => 'Pre-Registrations | Muhimbili National Hospital'])

    <section class="topps-panel">
        <div class="topps-panel-head">
            <h2>Pending Pre-Registrations</h2>
            <span class="topps-badge">18 pending</span>
        </div>
        <div class="topps-list">
            @foreach($registrations as $registration)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <strong>{{ $registration['name'] }}</strong>
                        <span>{{ $registration['facility'] }} | Submitted {{ $registration['submitted'] }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="topps-btn topps-btn-soft" onclick="alert('Viewing {{ $registration['name'] }}')">View</button>
                        <button type="button" class="topps-btn topps-btn-yellow" onclick="alert('Approved: {{ $registration['name'] }}')">Approve</button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
