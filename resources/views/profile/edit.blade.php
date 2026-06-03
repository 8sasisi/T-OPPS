@extends('layouts.app')

@section('title', 'Account Settings')

@push('styles')
<style>
    :root {
        --settings-primary: #016a4e;
        --settings-dark: #015c46;
        --settings-bg: #eef4f0;
        --settings-card: #ffffff;
        --settings-text: #1a2e28;
        --settings-muted: #6c8b7c;
        --settings-border: #dde9e3;
        --settings-success: #28a745;
        --settings-danger: #d9534f;
        --settings-warning: #ffc107;
    }

    .settings-page {
        color: var(--settings-text);
    }

    .settings-card {
        background: var(--settings-card);
        border: 1px solid var(--settings-border);
        border-radius: 1rem;
        box-shadow: 0 4px 18px rgba(1, 106, 78, 0.06);
    }

    .settings-nav {
        position: sticky;
        top: 86px;
    }

    .settings-nav .nav-link {
        display: flex;
        gap: 0.75rem;
        align-items: flex-start;
        color: var(--settings-text);
        border: 1px solid transparent;
        border-radius: 0.9rem;
        padding: 0.85rem;
        transition: 0.2s ease;
    }

    .settings-nav .nav-link i {
        width: 22px;
        margin-top: 0.15rem;
        color: var(--settings-primary);
    }

    .settings-nav .nav-link.active {
        background: var(--settings-primary);
        color: #ffffff;
    }

    .settings-nav .nav-link.active i,
    .settings-nav .nav-link.active small {
        color: rgba(255, 255, 255, 0.82);
    }

    .settings-nav .nav-link:hover:not(.active) {
        background: #f6fbf8;
        border-color: var(--settings-border);
    }

    .settings-section {
        display: none;
    }

    .settings-section.active {
        display: block;
    }

    .settings-section-title {
        font-size: 1.15rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
    }

    .settings-muted {
        color: var(--settings-muted);
    }

    .profile-photo-preview {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #c8f0e3;
        background: #eef4f0;
    }

    .profile-photo-fallback {
        width: 96px;
        height: 96px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #c8f0e3;
        color: var(--settings-primary);
        font-size: 2.2rem;
        font-weight: 800;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 1px var(--settings-border);
    }

    .strength-track {
        height: 0.55rem;
        border-radius: 999px;
        background: #e9f2ee;
        overflow: hidden;
    }

    .strength-track span {
        display: block;
        width: 0;
        height: 100%;
        transition: 0.2s ease;
        background: var(--settings-danger);
    }

    .settings-toggle-row {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        align-items: center;
        padding: 0.85rem 0;
        border-bottom: 1px solid var(--settings-border);
    }

    .settings-toggle-row:last-child {
        border-bottom: 0;
    }

    .danger-zone {
        border: 1px solid #f1b7b5;
        background: #fff8f8;
    }

    .device-current {
        background: #f0f9f5;
        border-color: #c8f0e3;
    }

    @media (max-width: 991.98px) {
        .settings-nav {
            position: static;
        }

        .settings-nav .nav {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
        }
    }

    @media (max-width: 575.98px) {
        .settings-nav .nav {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $dashboardRoute = match ($user->role) {
        'admin' => route('admin.dashboard'),
        'receptionist' => route('receptionist.dashboard'),
        'staff' => route('receptionist.dashboard'),
        default => route('patient.dashboard'),
    };

    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<div class="container-fluid px-4 py-3 settings-page">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1">Account Settings</h1>
            <p class="mb-0 settings-muted small">Manage your account preferences and personal information</p>
        </div>
        <a href="{{ $dashboardRoute }}" class="btn btn-outline-primary rounded-pill mb-2 mb-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Account settings saved successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Password updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-lg-3">
            <div class="settings-card settings-nav p-2">
                <div class="nav flex-column" role="tablist" aria-label="Account settings sections">
                    <button class="nav-link active text-start" type="button" data-settings-section="profile">
                        <i class="fas fa-user"></i><span><strong>Profile Information</strong><small class="d-block settings-muted">Personal details, name, email, phone</small></span>
                    </button>
                    <button class="nav-link text-start" type="button" data-settings-section="security">
                        <i class="fas fa-lock"></i><span><strong>Security</strong><small class="d-block settings-muted">Password, 2FA, login history</small></span>
                    </button>
                    <button class="nav-link text-start" type="button" data-settings-section="preferences">
                        <i class="fas fa-sliders-h"></i><span><strong>Preferences</strong><small class="d-block settings-muted">Language, notifications, theme</small></span>
                    </button>
                    <button class="nav-link text-start" type="button" data-settings-section="privacy">
                        <i class="fas fa-shield-alt"></i><span><strong>Privacy</strong><small class="d-block settings-muted">Data sharing, consent settings</small></span>
                    </button>
                    <button class="nav-link text-start" type="button" data-settings-section="notifications">
                        <i class="fas fa-bell"></i><span><strong>Notifications</strong><small class="d-block settings-muted">Email, SMS, push notifications</small></span>
                    </button>
                    <button class="nav-link text-start" type="button" data-settings-section="devices">
                        <i class="fas fa-mobile-alt"></i><span><strong>Connected Devices</strong><small class="d-block settings-muted">Active sessions, logged in devices</small></span>
                    </button>
                    <button class="nav-link text-start" type="button" data-settings-section="delete">
                        <i class="fas fa-trash-alt"></i><span><strong>Delete Account</strong><small class="d-block settings-muted">Account deletion option</small></span>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-9">
            <section class="settings-section active" id="settings-profile">
                <div class="settings-card p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                        <div>
                            <h2 class="settings-section-title"><i class="fas fa-user text-primary me-2"></i>Profile Information</h2>
                            <p class="settings-muted mb-0">Update your personal details and contact information.</p>
                        </div>
                        <button type="button" class="btn btn-outline-primary rounded-pill" id="editProfileBtn"><i class="fas fa-pen me-2"></i>Edit</button>
                    </div>

                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileSettingsForm">
                        @csrf
                        @method('patch')

                        <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile photo" class="profile-photo-preview" id="profilePhotoPreview">
                            @else
                                <div class="profile-photo-fallback" id="profilePhotoFallback">{{ $initials ?: 'U' }}</div>
                                <img src="" alt="Profile photo preview" class="profile-photo-preview d-none" id="profilePhotoPreview">
                            @endif
                            <div>
                                <label for="profile_photo" class="form-label fw-bold">Profile Photo</label>
                                <input id="profile_photo" name="profile_photo" type="file" class="form-control settings-profile-field" accept="image/*" disabled>
                                <div class="form-text">PNG or JPG, up to 2 MB.</div>
                            </div>
                            <span class="badge rounded-pill bg-success align-self-start">Email verified</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name</label>
                                <input id="name" name="name" type="text" class="form-control settings-profile-field @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autocomplete="name" disabled>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input id="email" name="email" type="email" class="form-control settings-profile-field @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username" disabled>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input id="phone" name="phone" type="tel" class="form-control settings-profile-field @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="+255 712 345 678" autocomplete="tel" disabled>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label for="date_of_birth" class="form-label">Date of Birth</label>
                                <input id="date_of_birth" name="date_of_birth" type="date" class="form-control settings-profile-field @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $user->patient->date_of_birth ?? '') }}" disabled>
                                @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select id="gender" name="gender" class="form-select settings-profile-field @error('gender') is-invalid @enderror" disabled>
                                    <option value="">Select Gender</option>
                                    <option value="male" @selected(old('gender', $user->patient->gender ?? '') === 'male')>Male</option>
                                    <option value="female" @selected(old('gender', $user->patient->gender ?? '') === 'female')>Female</option>
                                    <option value="other" @selected(old('gender', $user->patient->gender ?? '') === 'other')>Other</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label for="bio" class="form-label">Bio/About</label>
                                <textarea id="bio" class="form-control settings-profile-field" rows="3" placeholder="Short description" disabled></textarea>
                            </div>
                        </div>

                        @if($user->role === 'patient' && ! $user->patientProfile)
                            <div class="alert alert-warning mt-4 mb-0" role="alert">
                                Your patient profile is incomplete.
                                <a href="{{ route('patient.profile.create') }}" class="alert-link">Complete it here</a>.
                            </div>
                        @endif

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 settings-profile-action" disabled><i class="fas fa-save me-2"></i>Save Changes</button>
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 settings-profile-action" id="cancelProfileEdit" disabled>Cancel</button>
                        </div>
                    </form>
                </div>
            </section>

            <section class="settings-section" id="settings-security">
                <div class="settings-card p-3 p-md-4 mb-4">
                    <h2 class="settings-section-title"><i class="fas fa-lock text-primary me-2"></i>Password Management</h2>
                    <p class="settings-muted">Use a strong password and keep it private.</p>
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="update_password_current_password" class="form-label">Current Password</label>
                                <div class="input-group">
                                    <input id="update_password_current_password" name="current_password" type="password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
                                    <button class="btn btn-outline-secondary password-visibility-toggle" type="button" data-password-target="update_password_current_password" aria-label="Toggle current password visibility"><i class="fas fa-eye"></i></button>
                                </div>
                                @if($errors->updatePassword->has('current_password'))<div class="text-danger small mt-1">{{ $errors->updatePassword->first('current_password') }}</div>@endif
                            </div>
                            <div class="col-md-4">
                                <label for="update_password_password" class="form-label">New Password</label>
                                <div class="input-group">
                                    <input id="update_password_password" name="password" type="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
                                    <button class="btn btn-outline-secondary password-visibility-toggle" type="button" data-password-target="update_password_password" aria-label="Toggle new password visibility"><i class="fas fa-eye"></i></button>
                                </div>
                                <div class="strength-track mt-2"><span id="passwordStrengthBar"></span></div>
                                <div class="form-text" id="passwordStrengthText">Password strength: Not entered</div>
                                @if($errors->updatePassword->has('password'))<div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>@endif
                            </div>
                            <div class="col-md-4">
                                <label for="update_password_password_confirmation" class="form-label">Confirm New Password</label>
                                <div class="input-group">
                                    <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif" autocomplete="new-password">
                                    <button class="btn btn-outline-secondary password-visibility-toggle" type="button" data-password-target="update_password_password_confirmation" aria-label="Toggle password confirmation visibility"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 mt-4"><i class="fas fa-key me-2"></i>Update Password</button>
                    </form>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-xl-5">
                        <div class="settings-card p-3 p-md-4 h-100">
                            <h3 class="h6 fw-bold">Two-Factor Authentication</h3>
                            <p class="settings-muted small">Protect your account with an authenticator app and backup codes.</p>
                            <div class="settings-toggle-row">
                                <span>Enable 2FA</span>
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="twoFactorToggle"></div>
                            </div>
                            <div class="border rounded-4 p-3 mt-3 text-center">
                                <div class="mx-auto mb-2" style="width: 112px; height: 112px; background: repeating-linear-gradient(45deg,#1a2e28 0 6px,#fff 6px 12px); border: 8px solid #fff; box-shadow: 0 0 0 1px #dde9e3;"></div>
                                <div class="small settings-muted">Scan QR code with your authenticator app.</div>
                            </div>
                            <div class="mt-3">
                                <span class="badge bg-light text-dark border">A12B-C34D</span>
                                <span class="badge bg-light text-dark border">E56F-G78H</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7">
                        <div class="settings-card p-3 p-md-4 h-100">
                            <h3 class="h6 fw-bold">Login History</h3>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light"><tr><th>Date & Time</th><th>IP Address</th><th>Device/Browser</th><th>Location</th><th>Status</th></tr></thead>
                                    <tbody>
                                        <tr><td>Today 10:12 AM</td><td>196.249.87.10</td><td>Chrome on Windows</td><td>Dar es Salaam, Tanzania</td><td><span class="badge bg-success">Success</span></td></tr>
                                        <tr><td>Yesterday 08:44 PM</td><td>41.59.120.33</td><td>Safari on iPhone</td><td>Arusha, Tanzania</td><td><span class="badge bg-success">Success</span></td></tr>
                                        <tr><td>May 12 06:11 PM</td><td>102.23.44.10</td><td>Firefox on Android</td><td>Mwanza, Tanzania</td><td><span class="badge bg-danger">Failed</span></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="settings-section" id="settings-preferences">
                <div class="settings-card p-3 p-md-4">
                    <h2 class="settings-section-title"><i class="fas fa-sliders-h text-primary me-2"></i>Preferences</h2>
                    <p class="settings-muted">Customize language, theme, timezone, and notification defaults.</p>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label for="languagePreference" class="form-label">Preferred Language</label>
                            <select id="languagePreference" class="form-select">
                                <option>English (English)</option>
                                <option>Kiswahili (Swahili)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="timezonePreference" class="form-label">Timezone</label>
                            <select id="timezonePreference" class="form-select">
                                <option>East Africa Time (UTC+03:00)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <h3 class="h6 fw-bold mt-2">Theme Preferences</h3>
                            <div class="btn-group" role="group" aria-label="Theme preference">
                                <input type="radio" class="btn-check" name="theme_preference" id="themeLight" checked>
                                <label class="btn btn-outline-primary" for="themeLight">Light mode</label>
                                <input type="radio" class="btn-check" name="theme_preference" id="themeDark">
                                <label class="btn btn-outline-primary" for="themeDark">Dark mode</label>
                                <input type="radio" class="btn-check" name="theme_preference" id="themeSystem">
                                <label class="btn btn-outline-primary" for="themeSystem">System default</label>
                            </div>
                        </div>
                    </div>

                    <h3 class="h6 fw-bold mt-4">Notification Preferences</h3>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light"><tr><th>Type</th><th>Email</th><th>SMS</th><th>Push</th></tr></thead>
                            <tbody>
                                @foreach(['Appointment Reminders' => [1,1,1], 'Lab Results Available' => [1,0,1], 'Pre-registration Status' => [1,1,0], 'Payment Confirmations' => [1,0,1], 'Health Tips' => [0,0,1], 'System Updates' => [1,0,0]] as $type => $prefs)
                                    <tr>
                                        <td>{{ $type }}</td>
                                        @foreach($prefs as $checked)
                                            <td><input class="form-check-input" type="checkbox" @checked($checked)></td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="button" class="btn btn-primary rounded-pill px-4 settings-demo-save">Save Preferences</button>
                </div>
            </section>

            <section class="settings-section" id="settings-privacy">
                <div class="settings-card p-3 p-md-4">
                    <h2 class="settings-section-title"><i class="fas fa-shield-alt text-primary me-2"></i>Privacy</h2>
                    <p class="settings-muted">Control how your information is used and shared.</p>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h3 class="h6 fw-bold">Data Sharing Preferences</h3>
                            @foreach(['Share data with healthcare providers', 'Share anonymized data for research', 'Receive marketing communications'] as $label)
                                <div class="settings-toggle-row">
                                    <span>{{ $label }}</span>
                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" @checked($loop->first)></div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-6">
                            <h3 class="h6 fw-bold">Privacy Settings</h3>
                            <label class="form-label">Profile visibility</label>
                            <select class="form-select mb-3"><option>Only me</option><option>Private</option><option>Public</option></select>
                            <div class="settings-toggle-row"><span>Show email to other patients</span><div class="form-check form-switch"><input class="form-check-input" type="checkbox"></div></div>
                            <div class="settings-toggle-row"><span>Show phone number</span><div class="form-check form-switch"><input class="form-check-input" type="checkbox"></div></div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <button type="button" class="btn btn-outline-primary rounded-pill">View Consent Forms</button>
                        <button type="button" class="btn btn-outline-primary rounded-pill">Download Data</button>
                        <button type="button" class="btn btn-outline-danger rounded-pill">Request Data Deletion</button>
                        <span class="settings-muted small ms-md-auto">Last updated: {{ now()->format('M d, Y') }}</span>
                    </div>
                </div>
            </section>

            <section class="settings-section" id="settings-notifications">
                <div class="settings-card p-3 p-md-4">
                    <h2 class="settings-section-title"><i class="fas fa-bell text-primary me-2"></i>Notification Settings</h2>
                    <p class="settings-muted">Choose what alerts you receive.</p>
                    <div class="row g-4">
                        @foreach([
                            'Email Notifications' => ['Appointment confirmation', 'Appointment reminders (24 hours before)', 'Lab results available', 'Prescription ready', 'Monthly health summary'],
                            'SMS Notifications' => ['Appointment reminders', 'Emergency alerts', 'OTP for login'],
                            'Push Notifications (Browser)' => ['Real-time updates', 'New messages', 'Quick actions']
                        ] as $group => $items)
                            <div class="col-12 col-xl-4">
                                <div class="border rounded-4 p-3 h-100">
                                    <h3 class="h6 fw-bold">{{ $group }}</h3>
                                    @foreach($items as $item)
                                        <div class="settings-toggle-row">
                                            <span>{{ $item }}</span>
                                            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="settings-section" id="settings-devices">
                <div class="settings-card p-3 p-md-4">
                    <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                        <div>
                            <h2 class="settings-section-title"><i class="fas fa-mobile-alt text-primary me-2"></i>Connected Devices</h2>
                            <p class="settings-muted mb-0">Manage active sessions and logged-in devices.</p>
                        </div>
                        <button type="button" class="btn btn-outline-danger rounded-pill" id="revokeAllDevices">Revoke All</button>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light"><tr><th>Device</th><th>Browser</th><th>Location</th><th>Last Active</th><th class="text-end">Action</th></tr></thead>
                            <tbody>
                                <tr class="device-current"><td>Windows PC <span class="badge bg-success ms-1">This is me</span></td><td>Chrome</td><td>Dar es Salaam</td><td>Now</td><td class="text-end"><button class="btn btn-sm btn-outline-secondary" disabled>Current</button></td></tr>
                                <tr><td>iPhone 14</td><td>Safari</td><td>Dar es Salaam</td><td>5 mins ago</td><td class="text-end"><button class="btn btn-sm btn-outline-danger revoke-device">Revoke</button></td></tr>
                                <tr><td>Windows PC</td><td>Chrome</td><td>Arusha</td><td>2 hours ago</td><td class="text-end"><button class="btn btn-sm btn-outline-danger revoke-device">Revoke</button></td></tr>
                                <tr><td>MacBook Pro</td><td>Firefox</td><td>Mwanza</td><td>Yesterday</td><td class="text-end"><button class="btn btn-sm btn-outline-danger revoke-device">Revoke</button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section class="settings-section" id="settings-delete">
                <div class="settings-card danger-zone p-3 p-md-4">
                    <h2 class="settings-section-title text-danger"><i class="fas fa-trash-alt me-2"></i>Danger Zone</h2>
                    <p class="settings-muted">Once you delete your account, there is no going back. Please be certain.</p>
                    <button type="button" class="btn btn-outline-warning rounded-pill mb-3">Deactivate Account</button>
                    <form method="post" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                        @csrf
                        @method('delete')
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="deleteUnderstand">
                            <label class="form-check-label" for="deleteUnderstand">I understand that this action cannot be undone</label>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="deleteConfirmation" class="form-label">Type DELETE to confirm</label>
                                <input id="deleteConfirmation" type="text" class="form-control" autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label for="delete_password" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <input id="delete_password" name="password" type="password" class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif" autocomplete="current-password">
                                    <button class="btn btn-outline-secondary password-visibility-toggle" type="button" data-password-target="delete_password" aria-label="Toggle delete confirmation password visibility"><i class="fas fa-eye"></i></button>
                                </div>
                                @if($errors->userDeletion->has('password'))<div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>@endif
                            </div>
                        </div>
                        <button type="submit" class="btn btn-danger rounded-pill px-4 mt-4" id="deleteAccountButton" disabled>
                            <i class="fas fa-trash-alt me-2"></i>Delete Account
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const navButtons = document.querySelectorAll('[data-settings-section]');
    const sections = document.querySelectorAll('.settings-section');

    function activateSettingsSection(sectionName) {
        navButtons.forEach((button) => button.classList.toggle('active', button.dataset.settingsSection === sectionName));
        sections.forEach((section) => section.classList.toggle('active', section.id === `settings-${sectionName}`));
        history.replaceState(null, '', `#${sectionName}`);
    }

    navButtons.forEach((button) => {
        button.addEventListener('click', () => activateSettingsSection(button.dataset.settingsSection));
    });

    if (window.location.hash) {
        const section = window.location.hash.replace('#', '');
        if (document.getElementById(`settings-${section}`)) {
            activateSettingsSection(section);
        }
    }

    const profileFields = document.querySelectorAll('.settings-profile-field');
    const profileActions = document.querySelectorAll('.settings-profile-action');
    document.getElementById('editProfileBtn')?.addEventListener('click', () => {
        profileFields.forEach((field) => field.disabled = false);
        profileActions.forEach((action) => action.disabled = false);
    });
    document.getElementById('cancelProfileEdit')?.addEventListener('click', () => window.location.reload());

    document.getElementById('profile_photo')?.addEventListener('change', (event) => {
        const file = event.target.files?.[0];
        if (!file) return;
        const preview = document.getElementById('profilePhotoPreview');
        const fallback = document.getElementById('profilePhotoFallback');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
        fallback?.classList.add('d-none');
    });

    document.querySelectorAll('.password-visibility-toggle').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordTarget);
            const icon = button.querySelector('i');
            if (!input || !icon) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isHidden);
            icon.classList.toggle('fa-eye-slash', isHidden);
        });
    });

    const passwordInput = document.getElementById('update_password_password');
    passwordInput?.addEventListener('input', () => {
        const value = passwordInput.value;
        const bar = document.getElementById('passwordStrengthBar');
        const text = document.getElementById('passwordStrengthText');
        let score = 0;
        if (value.length >= 8) score += 1;
        if (/[A-Z]/.test(value)) score += 1;
        if (/[0-9]/.test(value)) score += 1;
        if (/[^A-Za-z0-9]/.test(value)) score += 1;
        const labels = ['Not entered', 'Weak', 'Medium', 'Strong', 'Strong'];
        const widths = ['0%', '30%', '60%', '100%', '100%'];
        const colors = ['#d9534f', '#d9534f', '#ffc107', '#28a745', '#28a745'];
        bar.style.width = widths[score];
        bar.style.background = colors[score];
        text.textContent = `Password strength: ${labels[score]}`;
    });

    document.querySelectorAll('.settings-demo-save').forEach((button) => {
        button.addEventListener('click', () => alert('Preference saved locally for this demo. Backend persistence can be connected next.'));
    });

    document.querySelectorAll('.revoke-device').forEach((button) => {
        button.addEventListener('click', () => button.closest('tr').remove());
    });
    document.getElementById('revokeAllDevices')?.addEventListener('click', () => {
        document.querySelectorAll('.revoke-device').forEach((button) => button.closest('tr').remove());
    });

    const deleteCheckbox = document.getElementById('deleteUnderstand');
    const deleteConfirmation = document.getElementById('deleteConfirmation');
    const deleteButton = document.getElementById('deleteAccountButton');
    function updateDeleteButton() {
        deleteButton.disabled = !(deleteCheckbox.checked && deleteConfirmation.value === 'DELETE');
    }
    deleteCheckbox?.addEventListener('change', updateDeleteButton);
    deleteConfirmation?.addEventListener('input', updateDeleteButton);
</script>
@endpush
