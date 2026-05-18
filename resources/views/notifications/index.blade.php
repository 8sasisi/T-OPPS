@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1">Notifications</h1>
            <p class="mb-0 text-muted small">Taarifa muhimu kuhusu akaunti yako, miadi, rekodi, na huduma za T-OPPS.</p>
        </div>
        <span class="badge rounded-pill bg-danger px-3 py-2">
            {{ $unreadCount }} unread
        </span>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="card card-custom bg-white">
                <div class="card-body p-0">
                    @forelse($notifications as $notification)
                        <div class="d-flex gap-3 p-3 p-md-4 border-bottom">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0
                                @if($notification['type'] === 'warning') bg-warning bg-opacity-10 text-warning
                                @elseif($notification['type'] === 'success') bg-success bg-opacity-10 text-success
                                @elseif($notification['type'] === 'appointment') bg-primary bg-opacity-10 text-primary
                                @else bg-info bg-opacity-10 text-info
                                @endif"
                                style="width: 46px; height: 46px;">
                                <i class="fas {{ $notification['icon'] }}"></i>
                            </div>

                            <div class="flex-grow-1">
                                <div class="d-flex align-items-start justify-content-between gap-2">
                                    <div>
                                        <h2 class="h6 mb-1">
                                            {{ $notification['title'] }}
                                            @if($notification['is_unread'])
                                                <span class="badge bg-danger rounded-pill ms-1">New</span>
                                            @endif
                                        </h2>
                                        <p class="mb-2 text-muted">{{ $notification['message'] }}</p>
                                    </div>
                                    <small class="text-muted text-nowrap">{{ $notification['time'] }}</small>
                                </div>

                                @if(!empty($notification['action_route']))
                                    <a href="{{ $notification['action_route'] }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        {{ $notification['action_label'] }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-center">
                            <i class="fas fa-bell-slash text-muted mb-3" style="font-size: 3rem;"></i>
                            <h2 class="h5">No notifications yet</h2>
                            <p class="text-muted mb-0">Taarifa mpya zitaonekana hapa.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card card-custom bg-white p-3 p-md-4">
                <h2 class="h6 mb-3 d-flex align-items-center">
                    <i class="fas fa-filter text-primary me-2"></i>Notification Types
                </h2>
                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0 d-flex justify-content-between">
                        <span>System updates</span>
                        <span class="badge bg-info rounded-pill">1</span>
                    </div>
                    <div class="list-group-item px-0 d-flex justify-content-between">
                        <span>Profile alerts</span>
                        <span class="badge bg-warning rounded-pill">1</span>
                    </div>
                    <div class="list-group-item px-0 d-flex justify-content-between">
                        <span>Appointments</span>
                        <span class="badge bg-primary rounded-pill">1</span>
                    </div>
                    <div class="list-group-item px-0 d-flex justify-content-between">
                        <span>Medical records</span>
                        <span class="badge bg-success rounded-pill">1</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
