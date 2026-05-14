@extends('layouts.app')

@section('content')
<div class="container py-5" style="background-color: #eef4f0; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0" style="border-radius: 1.5rem; box-shadow: 0 8px 20px rgba(0,0,0,0.05);">
                <div class="card-header p-4 text-white" style="background: linear-gradient(135deg, #015c46, #023e30); border-radius: 1.5rem 1.5rem 0 0;">
                    <h3 class="mb-0">Patient Registration Form</h3>
                    <p class="mb-0 opacity-75">Please provide accurate information to complete your pre-registration.</p>
                </div>
                <div class="card-body p-5" style="background-color: #ffffff;">
                    <form action="{{ route('patient.register.store') }}" method="POST">
                        @csrf
                        
                        <!-- 1. Patient Names -->
                        <h5 class="mb-4" style="color: #1a2e28; font-weight: 700; border-left: 4px solid #016a4e; padding-left: 15px;">1. Patient Names</h5>
                        <div class="row g-3 mb-5">
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">First Name</label>
                                <input type="text" name="first_name" class="form-control" placeholder="Enter first name" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Middle Name</label>
                                <input type="text" name="middle_name" class="form-control" placeholder="Enter middle name" style="border-color: #dde9e3; border-radius: 0.5rem;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Last Name</label>
                                <input type="text" name="last_name" class="form-control" placeholder="Enter last name" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                            </div>
                        </div>

                        <!-- 2. Date of Birth -->
                        <h5 class="mb-4" style="color: #1a2e28; font-weight: 700; border-left: 4px solid #016a4e; padding-left: 15px;">2. Date of Birth</h5>
                        <div class="row g-3 mb-5">
                            <div class="col-md-6">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Age</label>
                                <input type="text" name="age" class="form-control" placeholder="Enter age" style="border-color: #dde9e3; border-radius: 0.5rem;">
                            </div>
                        </div>

                        <!-- 3. Other Information -->
                        <h5 class="mb-4" style="color: #1a2e28; font-weight: 700; border-left: 4px solid #016a4e; padding-left: 15px;">3. Other Information(s)</h5>
                        <div class="row g-3 mb-5">
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Choose Gender</label>
                                <select name="gender" class="form-select" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" placeholder="(+255)-7********" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Educational Level</label>
                                <select name="educational_level" class="form-select" style="border-color: #dde9e3; border-radius: 0.5rem;">
                                    <option value="">Select Level</option>
                                    <option value="primary">Primary</option>
                                    <option value="secondary">Secondary</option>
                                    <option value="diploma">Diploma</option>
                                    <option value="degree">Degree</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Choose Country</label>
                                <select name="country" class="form-select" style="border-color: #dde9e3; border-radius: 0.5rem;">
                                    <option value="Tanzania">Tanzania</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Choose Religion</label>
                                <select name="religion" class="form-select" style="border-color: #dde9e3; border-radius: 0.5rem;">
                                    <option value="">Select Religion</option>
                                    <option value="Christianity">Christianity</option>
                                    <option value="Islam">Islam</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Enter Tribe</label>
                                <input type="text" name="tribe" class="form-control" placeholder="Enter tribe" style="border-color: #dde9e3; border-radius: 0.5rem;">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Choose Marital Status</label>
                                <select name="marital_status" class="form-select" style="border-color: #dde9e3; border-radius: 0.5rem;">
                                    <option value="single">Single</option>
                                    <option value="married">Married</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Choose Occupation</label>
                                <select name="occupation" class="form-select" style="border-color: #dde9e3; border-radius: 0.5rem;">
                                    <option value="">Select Occupation</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">VEO</label>
                                <input type="text" name="veo" class="form-control" placeholder="Village Executive Officer" style="border-color: #dde9e3; border-radius: 0.5rem;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Search Region</label>
                                <input type="text" name="region" class="form-control" placeholder="Type to search region..." style="border-color: #dde9e3; border-radius: 0.5rem;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Search LGA</label>
                                <input type="text" name="lga" class="form-control" placeholder="Type to search lga..." style="border-color: #dde9e3; border-radius: 0.5rem;">
                            </div>
                            <div class="col-12">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Patient Residence</label>
                                <input type="text" name="residence" class="form-control" placeholder="Enter physical residence" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                            </div>
                        </div>

                        <!-- 4. Next of Kin -->
                        <h5 class="mb-4" style="color: #1a2e28; font-weight: 700; border-left: 4px solid #016a4e; padding-left: 15px;">4. Next of Kin</h5>
                        <div class="row g-3 mb-5">
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Name of Next of Kin</label>
                                <input type="text" name="next_of_kin_name" class="form-control" placeholder="Full name" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Phone Number</label>
                                <input type="text" name="next_of_kin_phone" class="form-control" placeholder="(+255)-7********" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: #1f4e3f; font-weight: 500;">Relationship</label>
                                <input type="text" name="next_of_kin_relationship" class="form-control" placeholder="Relationship to patient" style="border-color: #dde9e3; border-radius: 0.5rem;" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn px-5 py-3 text-white fw-bold" style="background-color: #016a4e; border-radius: 2rem; box-shadow: 0 8px 20px rgba(1, 106, 78, 0.3);">
                                Register <i class="fas fa-check-circle ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-control:focus, .form-select:focus {
        border-color: #017a5a;
        box-shadow: 0 0 0 3px rgba(1, 122, 90, 0.2);
    }
    .form-control::placeholder {
        color: #8faa9e;
    }
</style>
@endsection