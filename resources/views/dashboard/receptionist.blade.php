@extends('layouts.app')

@section('title', 'Receptionist Dashboard')

@include('receptionist.partials.styles')

@section('content')
<div class="topps-page container-fluid px-3 px-xl-4 py-3">
    @include('receptionist.partials.topbar', ['title' => 'Receptionist Dashboard | Muhimbili National Hospital'])

    <div class="row g-3 mb-3">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="topps-stat-card">
                <div class="topps-muted">Checked-in Today</div>
                <strong>24</strong>
                <span>+8 from yesterday</span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="topps-stat-card">
                <div class="topps-muted">Waiting Queue</div>
                <strong>12</strong>
                <span>Avg wait: 25 min</span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="topps-stat-card">
                <div class="topps-muted">Appointments</div>
                <strong>45</strong>
                <span>5 urgent reviews</span>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="topps-stat-card">
                <div class="topps-muted">Pending Pre-regs</div>
                <strong>18</strong>
                <span>Need review</span>
            </div>
        </div>
    </div>

    <div class="topps-grid mb-3">
        <section class="topps-panel">
            <div class="topps-panel-head">
                <h2>Priority Queue</h2>
                <a class="topps-btn topps-btn-soft" href="{{ route('receptionist.queue') }}">Open Queue</a>
            </div>
            <div class="topps-list">
                <div><strong>Asha Mhando</strong><span>Emergency | Waiting</span></div>
                <div><strong>James Wilson</strong><span>Booked | In progress</span></div>
                <div><strong>Neema Baraka</strong><span>General medicine | Waiting</span></div>
            </div>
        </section>

        <section class="topps-panel">
            <div class="topps-panel-head">
                <h2>Today Snapshot</h2>
                <a class="topps-btn topps-btn-soft" href="{{ route('receptionist.reports') }}">View Reports</a>
            </div>
            <div class="topps-summary-grid">
                <div>Completed<strong>12</strong></div>
                <div>In Progress<strong>8</strong></div>
                <div>Cancelled<strong>3</strong></div>
                <div>Booked<strong>45</strong></div>
                <div>Pre-regs<strong>18</strong></div>
            </div>
        </section>
    </div>

    <section class="topps-panel">
        <div class="topps-panel-head">
            <h2>Facility Status</h2>
            <span class="topps-badge">75% capacity</span>
        </div>
        <div class="topps-capacity-track mb-2"><span class="topps-capacity-fill"></span></div>
        <div class="row g-3">
            <div class="col-12 col-sm-6 col-lg-3"><strong>45/60</strong><div class="topps-muted">Patients</div></div>
            <div class="col-12 col-sm-6 col-lg-3"><strong>4</strong><div class="topps-muted">Doctors</div></div>
            <div class="col-12 col-sm-6 col-lg-3"><strong>8</strong><div class="topps-muted">Nurses</div></div>
            <div class="col-12 col-sm-6 col-lg-3"><strong>08:00-20:00</strong><div class="topps-muted">Hours</div></div>
        </div>
    </section>
</div>
@endsection
