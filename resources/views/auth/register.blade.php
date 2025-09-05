
@extends('layouts.app')

@section('title', 'Employee Registration')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endpush

@section('content')
<div class="register-container">
    <div class="register-card">
        <h2 class="form-title">Employee Registration Form</h2>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('employee.register.post') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Profile Picture -->
            <div class="profile-section">
                <div class="profile-picture-container">
                    <img id="profilePreview" src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCA4MCA4MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPGNpcmNsZSBjeD0iNDAiIGN5PSI0MCIgcj0iNDAiIGZpbGw9IiNFNUU1RTUiLz4KPGNpcmNsZSBjeD0iNDAiIGN5PSIzMiIgcj0iMTIiIGZpbGw9IiM5OTk5OTkiLz4KPHBhdGggZD0iTTI0IDU2QzI0IDQ4IDMxLjE2IDQ4IDQwIDQ4QzQ4Ljg0IDQ4IDU2IDQ4IDU2IDU2VjY0SDI0VjU2WiIgZmlsbD0iIzk5OTk5OSIvPgo8L3N2Zz4K" alt="Profile Picture" class="profile-picture-preview">
                    <label for="profile_picture" class="upload-profile-btn">Upload Profile Pic</label>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*" style="display: none;">
                </div>
            </div>

            <!-- Basic Information -->
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-input" value="{{ old('full_name') }}" required>
            </div>

         <div class="form-group">
    <label class="form-label">Date of Birth</label>
    <input type="date" name="date_of_birth" class="form-input" value="{{ old('date_of_birth') }}" max="{{ date('Y-m-d', strtotime('-1 day')) }}" required>
</div>



            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" required>
            </div>

            <div class="form-group">
                <label class="form-label">Re-Password</label>
                <input type="password" name="password_confirmation" class="form-input" required>
            </div>

            <!-- Qualifications -->
            <div class="form-group">
                <label class="form-label">Add your Qualifications</label>
                <div id="qualifications-container">
                    <div class="dynamic-field">
                        <input type="text" name="qualifications[]" class="form-input" placeholder="Qualification 1" required>
                        <button type="button" class="btn-remove" onclick="removeField(this)" style="display: none;">Remove</button>
                    </div>
                </div>
                <button type="button" class="btn-add" onclick="addQualification()">Add Qualification</button>
            </div>

            <!-- Experiences -->
            <div class="form-group">
                <label class="form-label">Add your Experiences</label>
                <div id="experiences-container">
                    <div class="dynamic-field">
                        <input type="text" name="experiences[]" class="form-input" placeholder="Experience 1" required>
                        <button type="button" class="btn-remove" onclick="removeField(this)" style="display: none;">Remove</button>
                    </div>
                </div>
                <button type="button" class="btn-add" onclick="addExperience()">Add Experience</button>
            </div>

            <!-- Permanent Address -->
            <div class="form-group">
                <label class="form-label">Permanent Address</label>
                <input type="text" name="permanent_address_line1" class="form-input" placeholder="Line 1" value="{{ old('permanent_address_line1') }}" required>
            </div>

            <div class="form-group">
                <input type="text" name="permanent_address_line2" class="form-input" placeholder="Line 2" value="{{ old('permanent_address_line2') }}">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <input type="text" name="permanent_city" class="form-input" placeholder="City" value="{{ old('permanent_city') }}" required>
                </div>
                <div class="form-group">
                    <select name="permanent_state" class="form-select" required>
                        <option value="">Select State</option>
                        <option value="Andhra Pradesh" {{ old('permanent_state') == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                        <option value="Arunachal Pradesh" {{ old('permanent_state') == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                        <option value="Assam" {{ old('permanent_state') == 'Assam' ? 'selected' : '' }}>Assam</option>
                        <option value="Bihar" {{ old('permanent_state') == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                        <option value="Chhattisgarh" {{ old('permanent_state') == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                        <option value="Delhi" {{ old('permanent_state') == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                        <option value="Goa" {{ old('permanent_state') == 'Goa' ? 'selected' : '' }}>Goa</option>
                        <option value="Gujarat" {{ old('permanent_state') == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                        <option value="Haryana" {{ old('permanent_state') == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                        <option value="Himachal Pradesh" {{ old('permanent_state') == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                        <option value="Karnataka" {{ old('permanent_state') == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                        <option value="Kerala" {{ old('permanent_state') == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                        <option value="Maharashtra" {{ old('permanent_state') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                        <option value="Punjab" {{ old('permanent_state') == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                        <option value="Rajasthan" {{ old('permanent_state') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                        <option value="Tamil Nadu" {{ old('permanent_state') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                        <option value="Uttar Pradesh" {{ old('permanent_state') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                        <option value="West Bengal" {{ old('permanent_state') == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                    </select>
                </div>
            </div>

            <!-- Current Address -->
            <div class="form-group">
                <label class="form-label">Current Address</label>
                <input type="text" name="current_address_line1" class="form-input" placeholder="Line 1" value="{{ old('current_address_line1') }}" required>
            </div>

            <div class="form-group">
                <input type="text" name="current_address_line2" class="form-input" placeholder="Line 2" value="{{ old('current_address_line2') }}">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <input type="text" name="current_city" class="form-input" placeholder="City" value="{{ old('current_city') }}" required>
                </div>
                <div class="form-group">
                    <select name="current_state" class="form-select" required>
                        <option value="">Select State</option>
                        <option value="Andhra Pradesh" {{ old('current_state') == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                        <option value="Arunachal Pradesh" {{ old('current_state') == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                        <option value="Assam" {{ old('current_state') == 'Assam' ? 'selected' : '' }}>Assam</option>
                        <option value="Bihar" {{ old('current_state') == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                        <option value="Chhattisgarh" {{ old('current_state') == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                        <option value="Delhi" {{ old('current_state') == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                        <option value="Goa" {{ old('current_state') == 'Goa' ? 'selected' : '' }}>Goa</option>
                        <option value="Gujarat" {{ old('current_state') == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                        <option value="Haryana" {{ old('current_state') == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                        <option value="Himachal Pradesh" {{ old('current_state') == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                        <option value="Karnataka" {{ old('current_state') == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                        <option value="Kerala" {{ old('current_state') == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                        <option value="Maharashtra" {{ old('current_state') == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                        <option value="Punjab" {{ old('current_state') == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                        <option value="Rajasthan" {{ old('current_state') == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                        <option value="Tamil Nadu" {{ old('current_state') == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                        <option value="Uttar Pradesh" {{ old('current_state') == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                        <option value="West Bengal" {{ old('current_state') == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Sign Up</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
let qualificationCount = 1;
let experienceCount = 1;

function addQualification() {
    qualificationCount++;
    const container = document.getElementById('qualifications-container');
    const div = document.createElement('div');
    div.className = 'dynamic-field';
    div.innerHTML = `
        <input type="text" name="qualifications[]" class="form-input" placeholder="Qualification ${qualificationCount}" required>
        <button type="button" class="btn-remove" onclick="removeField(this)">Remove</button>
    `;
    container.appendChild(div);
    updateRemoveButtons('qualifications-container');
}

function addExperience() {
    experienceCount++;
    const container = document.getElementById('experiences-container');
    const div = document.createElement('div');
    div.className = 'dynamic-field';
    div.innerHTML = `
        <input type="text" name="experiences[]" class="form-input" placeholder="Experience ${experienceCount}" required>
        <button type="button" class="btn-remove" onclick="removeField(this)">Remove</button>
    `;
    container.appendChild(div);
    updateRemoveButtons('experiences-container');
}

function removeField(button) {
    const container = button.closest('.dynamic-field').parentNode;
    button.closest('.dynamic-field').remove();
    updateRemoveButtons(container.id);
}

function updateRemoveButtons(containerId) {
    const container = document.getElementById(containerId);
    const fields = container.querySelectorAll('.dynamic-field');
    
    fields.forEach((field, index) => {
        const removeBtn = field.querySelector('.btn-remove');
        if (fields.length > 1) {
            removeBtn.style.display = 'block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

// Profile picture preview
document.getElementById('profile_picture').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profilePreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush