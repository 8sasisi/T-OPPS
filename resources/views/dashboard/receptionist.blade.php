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
                 <strong>{{ $checkedInCount ?? 0 }}</strong>
                 <span>+{{ $checkedInCountChange ?? 0 }} from yesterday</span>
             </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
<div class="topps-stat-card">
                 <div class="topps-muted">Waiting Queue</div>
                 <strong>{{ $waitingCount ?? 0 }}</strong>
                 <span>Avg wait: {{ $avgWaitTime ?? 0 }} min</span>
             </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3 ">
<div class="topps-stat-card">
                 <div class="topps-muted">Appointments</div>
                 <strong>{{ $todayAppointmentCount ?? 0 }}</strong>
                 <span>{{ $urgentReviews ?? 0 }} urgent reviews</span>
             </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
<div class="topps-stat-card">
                 <div class="topps-muted">Pending Pre-regs</div>
                 <strong>{{ $pendingPreRegistrationCount ?? 0 }}</strong>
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
                @forelse($queue as $item)
                   <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 0; border-bottom: 1px solid #eee;">
                       <div style="
                           min-width: 2.5rem;
                           width: 2.5rem;
                           height: 2.5rem;
                           border-radius: 50%;
                           background: linear-gradient(135deg, #016a4e, #00897b);
                           display: flex;
                           align-items: center;
                           justify-content: center;
                           color: white;
                           font-weight: 700;
                           font-size: 1rem;
                           box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                       ">
                           {{ strtoupper(substr($item['patient'], 0, 1)) }}
                       </div>
                       <div style="flex: 1; min-width: 0;">
                           <div style="font-weight: 600; font-size: 0.9rem; color: #016a4e;">{{ $item['number'] }}. {{ $item['type'] }}</div>
                           <strong style="display: block; font-size: 0.95rem;">{{ $item['patient'] }}</strong>
                           <span style="display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 0.8rem; color: #999;">
                               {{ $item['status'] }}
                           </span>
                       </div>
                   </div>
               @empty
                   <div class="topps-muted py-2">No patients currently in queue.</div>
               @endforelse
            </div>
        </section>

        <section class="topps-panel">
            <div class="topps-panel-head">
                <h2>Today Snapshot</h2>
                <a class="topps-btn topps-btn-soft" href="{{ route('receptionist.reports') }}">View Reports</a>
            </div>
<div class="topps-summary-grid">
                 <div>Completed<strong>{{ $completedCount ?? 0 }}</strong></div>
                 <div>In Progress<strong>{{ $inProgressCount ?? 0 }}</strong></div>
                 <div>Cancelled<strong>{{ $cancelledCount ?? 0 }}</strong></div>
                 <div>Booked<strong>{{ $bookedCount ?? 0 }}</strong></div>
                 <div>Pre-regs<strong>{{ $pendingPreRegistrationCount ?? 0 }}</strong></div>
             </div>
        </section>
    </div>

    <section class="topps-panel">
<div class="topps-panel-head">
             <h2>Facility Status</h2>
             <span class="topps-badge">{{ $patientCount > 0 && $patientCapacity > 0 ? round(($patientCount / $patientCapacity) * 100) : 0 }}% capacity</span>
         </div>
        <div class="topps-capacity-track mb-2"><span class="topps-capacity-fill"></span></div>
        <div class="row g-3">
<div class="col-12 col-sm-6 col-lg-3"><strong>{{ $patientCount ?? 0 }}/{{ $patientCapacity ?? 60 }}</strong><div class="topps-muted">Patients</div></div>
             <div class="col-12 col-sm-6 col-lg-3"><strong>{{ $doctorsCount ?? 0 }}</strong><div class="topps-muted">Doctors</div></div>
             <div class="col-12 col-sm-6 col-lg-3"><strong>{{ $nursesCount ?? 0 }}</strong><div class="topps-muted">Nurses</div></div>
             <div class="col-12 col-sm-6 col-lg-3"><strong>08:00-20:00</strong><div class="topps-muted">Hours</div></div>
        </div>
    </section>
</div>
@endsection
