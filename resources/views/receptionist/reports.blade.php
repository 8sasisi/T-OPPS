@extends('layouts.app')

@section('title', 'Receptionist Reports')

@include('receptionist.partials.styles')

@section('content')
<div class="topps-page container-fluid px-3 px-xl-4 py-3">
    @include('receptionist.partials.topbar', ['title' => 'Reports | Muhimbili National Hospital'])

    <section class="topps-panel mb-3">
        <div class="topps-filter-row">
            <div>
                <label class="form-label fw-bold small" for="reportDate">Report date</label>
                <input class="form-control topps-input" id="reportDate" type="date" value="2026-03-06">
            </div>
            <button type="button" class="topps-btn topps-btn-soft" onclick="alert('Exporting report to Excel')">Export</button>
            <button type="button" class="topps-btn" onclick="window.print()">Print</button>
        </div>
    </section>

    <section class="topps-panel">
        <div class="topps-panel-head">
            <h2>Daily Summary</h2>
            <span class="topps-badge">Today</span>
        </div>
        <div class="topps-summary-grid">
            <div>Checked-in<strong>24</strong></div>
            <div>Waiting<strong>12</strong></div>
            <div>Appointments<strong>45</strong></div>
            <div>Completed<strong>12</strong></div>
            <div>Cancelled<strong>3</strong></div>
        </div>
    </section>
</div>
@endsection
