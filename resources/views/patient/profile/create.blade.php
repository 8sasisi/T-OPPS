@extends('layouts.app')

@section('title', 'Complete Patient Profile')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1">Complete Patient Profile</h1>
            <p class="mb-0 text-muted small">Provide your registration details so the care team can prepare for your visits.</p>
        </div>
        <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-primary rounded-pill mb-2 mb-sm-0">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="card card-custom bg-white">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('patient.profile.store') }}" method="POST">
                @csrf

                <h5 class="mb-3">Patient Names</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="first_name" class="form-label">First Name</label>
                        <input id="first_name" type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}" required>
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="middle_name" class="form-label">Middle Name</label>
                        <input id="middle_name" type="text" name="middle_name" class="form-control @error('middle_name') is-invalid @enderror" value="{{ old('middle_name') }}">
                        @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input id="last_name" type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}" required>
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h5 class="mb-3">Personal Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                        <input id="date_of_birth" type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth') }}" required>
                        @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <label for="age" class="form-label">Age</label>
                        <input id="age" type="text" name="age" class="form-control @error('age') is-invalid @enderror" value="{{ old('age') }}" readonly required>
                        <div class="form-text">Auto-filled from date of birth.</div>
                        @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select Gender</option>
                            <option value="male" @selected(old('gender') === 'male')>Male</option>
                            <option value="female" @selected(old('gender') === 'female')>Female</option>
                            <option value="other" @selected(old('gender') === 'other')>Other</option>
                        </select>
                        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <input id="phone_number" type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number') }}" placeholder="+255-7********" required>
                        @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h5 class="mb-3">Background</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="educational_level" class="form-label">Educational Level</label>
                        <select id="educational_level" name="educational_level" class="form-select @error('educational_level') is-invalid @enderror" required>
                            <option value="">Select Level</option>
                            <option value="primary" @selected(old('educational_level') === 'primary')>Primary</option>
                            <option value="secondary" @selected(old('educational_level') === 'secondary')>Secondary</option>
                            <option value="diploma" @selected(old('educational_level') === 'diploma')>Diploma</option>
                            <option value="degree" @selected(old('educational_level') === 'degree')>Degree</option>
                        </select>
                        @error('educational_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="country" class="form-label">Country</label>
                        <input id="country" type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', 'Tanzania') }}" required>
                        @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="religion" class="form-label">Religion</label>
                        <input id="religion" type="text" name="religion" class="form-control @error('religion') is-invalid @enderror" value="{{ old('religion') }}" required>
                        @error('religion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="tribe" class="form-label">Tribe</label>
                        <input id="tribe" type="text" name="tribe" list="tanzanian_tribes" class="form-control @error('tribe') is-invalid @enderror" value="{{ old('tribe') }}" placeholder="Start typing your tribe">
                        <datalist id="tanzanian_tribes">
                            @foreach([
                                'Akie', 'Alagwa', 'Arusha', 'Assa', 'Bena', 'Bende', 'Bondei', 'Bungu', 'Burunge', 'Chaga', 'Datooga', 'Digo',
                                'Doe', 'Fipa', 'Gogo', 'Gorowa', 'Gweno', 'Ha', 'Hadza', 'Hangaza', 'Haya', 'Hehe', 'Ikizu', 'Iraqw',
                                'Isanzu', 'Jita', 'Kaguru', 'Kami', 'Kara', 'Kerewe', 'Kinga', 'Kisi', 'Kisankasa', 'Kuria', 'Kutu', 'Kwaya',
                                'Kwavi', 'Lambya', 'Luguru', 'Luo', 'Maasai', 'Machinga', 'Magoma', 'Makonde', 'Makua', 'Malila', 'Mambwe',
                                'Matengo', 'Matumbi', 'Maviha', 'Mbowe', 'Mbunga', 'Meru', 'Mbugu', 'Ndali', 'Ndamba', 'Ndendeule', 'Ngasa',
                                'Ngindo', 'Ngoni', 'Ngulu', 'Nyakyusa', 'Nyamwanga', 'Nyamwezi', 'Nyaturu', 'Nyiha', 'Pangwa', 'Pare', 'Pimbwe',
                                'Pogolo', 'Rangi', 'Rufiji', 'Rungwa', 'Safwa', 'Sagara', 'Sandawe', 'Shambaa', 'Shirazi', 'Sizaki', 'Suba',
                                'Sukuma', 'Swahili', 'Taturu', 'Taveta', 'Tongwe', 'Vidunda', 'Vinza', 'Wanda', 'Wanji', 'Yao', 'Zanaki',
                                'Zaramo', 'Zigua', 'Zinza'
                            ] as $tribe)
                                <option value="{{ $tribe }}"></option>
                            @endforeach
                        </datalist>
                        @error('tribe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="marital_status" class="form-label">Marital Status</label>
                        <select id="marital_status" name="marital_status" class="form-select @error('marital_status') is-invalid @enderror" required>
                            <option value="">Select Marital Status</option>
                            <option value="single" @selected(old('marital_status') === 'single')>Single</option>
                            <option value="married" @selected(old('marital_status') === 'married')>Married</option>
                            <option value="divorced" @selected(old('marital_status') === 'divorced')>Divorced</option>
                            <option value="widowed" @selected(old('marital_status') === 'widowed')>Widowed</option>
                            <option value="separated" @selected(old('marital_status') === 'separated')>Separated</option>
                        </select>
                        @error('marital_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="occupation" class="form-label">Occupation</label>
                        <input id="occupation" type="text" name="occupation" class="form-control @error('occupation') is-invalid @enderror" value="{{ old('occupation') }}" required>
                        @error('occupation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h5 class="mb-3">Residence</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label for="veo" class="form-label">Village/Street Officer Name</label>
                        <input id="veo" type="text" name="veo" class="form-control @error('veo') is-invalid @enderror" value="{{ old('veo') }}" placeholder="Village or street leader">
                        <div class="form-text">Previously known as VEO.</div>
                        @error('veo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="region" class="form-label">Region</label>
                        <input id="region" type="text" name="region" list="tanzania_regions" class="form-control @error('region') is-invalid @enderror" value="{{ old('region') }}" placeholder="Select a Tanzania region" required>
                        <datalist id="tanzania_regions">
                            @foreach(array_keys(config('tanzania.administrative_areas')) as $region)
                                <option value="{{ $region }}"></option>
                            @endforeach
                        </datalist>
                        @error('region')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="lga" class="form-label">Council / District</label>
                        <input id="lga" type="text" name="lga" list="tanzania_councils" class="form-control @error('lga') is-invalid @enderror" value="{{ old('lga') }}" placeholder="Select council/district after region" required>
                        <datalist id="tanzania_councils"></datalist>
                        <div class="form-text">Choose a real council/district from the selected region.</div>
                        @error('lga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label for="residence" class="form-label">Residence</label>
                        <input id="residence" type="text" name="residence" class="form-control @error('residence') is-invalid @enderror" value="{{ old('residence') }}" required>
                        @error('residence')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h5 class="mb-3">Next of Kin</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="next_of_kin_name" class="form-label">Name</label>
                        <input id="next_of_kin_name" type="text" name="next_of_kin_name" class="form-control @error('next_of_kin_name') is-invalid @enderror" value="{{ old('next_of_kin_name') }}" required>
                        @error('next_of_kin_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="next_of_kin_phone" class="form-label">Phone Number</label>
                        <input id="next_of_kin_phone" type="text" name="next_of_kin_phone" class="form-control @error('next_of_kin_phone') is-invalid @enderror" value="{{ old('next_of_kin_phone') }}" placeholder="+255-7********" required>
                        @error('next_of_kin_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="next_of_kin_relationship" class="form-label">Relationship</label>
                        <input id="next_of_kin_relationship" type="text" name="next_of_kin_relationship" class="form-control @error('next_of_kin_relationship') is-invalid @enderror" value="{{ old('next_of_kin_relationship') }}" required>
                        @error('next_of_kin_relationship')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('patient.dashboard') }}" class="btn btn-outline-secondary rounded-pill">Cancel</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-check-circle me-2"></i>Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dateOfBirthInput = document.getElementById('date_of_birth');
    const ageInput = document.getElementById('age');
    const regionInput = document.getElementById('region');
    const councilInput = document.getElementById('lga');
    const councilDatalist = document.getElementById('tanzania_councils');
    const administrativeAreas = @json(config('tanzania.administrative_areas'));

    function calculateAgeFromDateOfBirth() {
        if (!dateOfBirthInput || !ageInput || !dateOfBirthInput.value) {
            return;
        }

        const birthDate = new Date(dateOfBirthInput.value);
        const today = new Date();

        if (Number.isNaN(birthDate.getTime()) || birthDate > today) {
            ageInput.value = '';
            return;
        }

        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDifference = today.getMonth() - birthDate.getMonth();
        const dayDifference = today.getDate() - birthDate.getDate();

        if (monthDifference < 0 || (monthDifference === 0 && dayDifference < 0)) {
            age -= 1;
        }

        ageInput.value = age.toString();
    }

    dateOfBirthInput?.addEventListener('change', calculateAgeFromDateOfBirth);
    calculateAgeFromDateOfBirth();

    function refreshCouncilOptions() {
        if (!regionInput || !councilInput || !councilDatalist) {
            return;
        }

        const councils = administrativeAreas[regionInput.value] || [];
        const currentCouncilIsValid = councils.includes(councilInput.value);

        councilDatalist.innerHTML = '';
        councils.forEach((council) => {
            const option = document.createElement('option');
            option.value = council;
            councilDatalist.appendChild(option);
        });

        if (councilInput.value && !currentCouncilIsValid) {
            councilInput.value = '';
        }
    }

    regionInput?.addEventListener('change', refreshCouncilOptions);
    regionInput?.addEventListener('input', refreshCouncilOptions);
    refreshCouncilOptions();
</script>
@endpush
