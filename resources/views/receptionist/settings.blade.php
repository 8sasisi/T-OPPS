@extends('layouts.app')

@section('title', 'Receptionist Settings')

@include('receptionist.partials.styles')

@section('content')
<div class="topps-page container-fluid px-3 px-xl-4 py-3">
    @include('receptionist.partials.topbar', ['title' => 'Settings | Muhimbili National Hospital'])

    <div class="topps-grid">
        <section class="topps-panel">
            <div class="topps-panel-head">
                <h2>Account</h2>
                <a class="topps-btn topps-btn-soft" href="{{ route('profile.edit') }}">Edit Profile</a>
            </div>
            <div class="topps-list">
                <div><strong>{{ $user->name }}</strong><span>Receptionist account</span></div>
                <div><strong>{{ $user->email }}</strong><span>Login email</span></div>
            </div>
        </section>

        <section class="topps-panel">
            <div class="topps-panel-head">
                <h2>Security</h2>
                <span class="topps-badge">AES-256 | TLS 1.3</span>
            </div>
            <div class="topps-list">
                <div><strong>Session protection</strong><span>Authenticated receptionist area</span></div>
                <div><strong>Role access</strong><span>Receptionist routes only</span></div>
            </div>
        </section>
    </div>
</div>
@endsection
