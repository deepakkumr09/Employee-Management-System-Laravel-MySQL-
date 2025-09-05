
@extends('layouts.app')

@section('title', 'Employee Profile')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="profile-container">
    <div class="profile-card">
        <h2 class="form-title">Employee Profile</h2>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <form id="profileForm" action="{{ route('employee.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Profile Picture Section -->
            <div class="profile-header">
                <div class="profile-picture-container">
                    @if($employee->profile_picture)
                        <img id="profilePreview" src="{{ asset('storage/' . $employee->profile_picture) }}" alt="Profile Picture" class="profile-picture">
                    @else
                        <img id="profilePreview" src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxjaXJjbGUgY3g9IjUwIiBjeT0iNTAiIHI9IjUwIiBmaWxsPSIjRTVFNUU1Ii8+CjxjaXJjbGUgY3g9IjUwIiBjeT0iNDAiIHI9IjE1IiBmaWxsPSIjOTk5OTk5Ii8+CjxwYXRoIGQ9Ik0zMCA3MkMzMCA2MCAzOC4zNiA2MCA1MCA2MEM2MS42NCA2MCA3MCA2MCA3MCA3MlY4MEgzMFY3MloiIGZpbGw9IiM5OTk5OTkiLz4KPHN2Zz4K" alt="Profile Picture" class="profile-picture">
                    @endif
                    <div class="edit-icon" onclick="document.getElementById('profile_picture').click();">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="white">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                    </div>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*" style="display: none;">
                </div>
                <div class="profile-info">
                    <h3 class="profile-name editable" data-field="full_name">{{ $employee->full_name }}</h3>
                    <input type="text" name="full_name" value="{{ $employee->full_name }}" class="edit-input" style="display: none;" required>
                    
                    <p class="profile-email">{{ $employee->email }}</p>
                    <p class="profile-dob editable" data-field="date_of_birth">DOB: {{ \Carbon\Carbon::parse($employee->date_of_birth)->format('j M Y') }}</p>
                    <input type="date" 
       name="date_of_birth" 
       value="{{ $employee->date_of_birth }}" 
       class="edit-input" 
       style="display: none;" 
       required 
       max="{{ \Carbon\Carbon::now()->toDateString() }}">

                </div>
            </div>

            <!-- Qualifications and Experiences -->
            <div class="info-grid">
                <div class="info-section">
                    <h4>Qualifications</h4>
                    <div id="qualifications-display">
                        @foreach($employee->qualifications as $qualification)
                        <div class="info-item">{{ $qualification->qualification }}</div>
                        @endforeach
                    </div>
                    <div id="qualifications-edit" style="display: none;">
                        @foreach($employee->qualifications as $index => $qualification)
                        <div class="dynamic-field">
                            <input type="text" name="qualifications[]" value="{{ $qualification->qualification }}" class="form-input" required>
                            <button type="button" class="btn-remove" onclick="removeField(this)" style="{{ $loop->first && $loop->count == 1 ? 'display: none;' : '' }}">Remove</button>
                        </div>
                        @endforeach
                        <button type="button" class="btn-add" onclick="addQualification()">Add Qualification</button>
                    </div>
                    <div class="edit-icon-small" onclick="toggleEdit('qualifications')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#007bff">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                    </div>
                </div>

                <div class="info-section">
                    <h4>Experiences</h4>
                    <div id="experiences-display">
                        @foreach($employee->experiences as $experience)
                        <div class="info-item">{{ $experience->experience }}</div>
                        @endforeach
                    </div>
                    <div id="experiences-edit" style="display: none;">
                        @foreach($employee->experiences as $index => $experience)
                        <div class="dynamic-field">
                            <input type="text" name="experiences[]" value="{{ $experience->experience }}" class="form-input" required>
                            <button type="button" class="btn-remove" onclick="removeField(this)" style="{{ $loop->first && $loop->count == 1 ? 'display: none;' : '' }}">Remove</button>
                        </div>
                        @endforeach
                        <button type="button" class="btn-add" onclick="addExperience()">Add Experience</button>
                    </div>
                    <div class="edit-icon-small" onclick="toggleEdit('experiences')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#007bff">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Address Information -->
            <div class="address-grid">
                <div class="address-section">
                    <h4>Current Address</h4>
                    <div id="current-address-display">
                        <div class="address-line">{{ $employee->current_address_line1 }}</div>
                        @if($employee->current_address_line2)
                        <div class="address-line">{{ $employee->current_address_line2 }}</div>
                        @endif
                        <div class="address-line">{{ $employee->current_city }}</div>
                        <div class="address-line">{{ $employee->current_state }}</div>
                    </div>
                    <div id="current-address-edit" style="display: none;">
                        <div class="form-group">
                            <input type="text" name="current_address_line1" value="{{ $employee->current_address_line1 }}" class="form-input" placeholder="Line 1" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="current_address_line2" value="{{ $employee->current_address_line2 }}" class="form-input" placeholder="Line 2">
                        </div>
                        <div class="form-group">
                            <input type="text" name="current_city" value="{{ $employee->current_city }}" class="form-input" placeholder="City" required>
                        </div>
                        <div class="form-group">
                            <select name="current_state" class="form-select" required>
                                <option value="">Select State</option>
                                <option value="Andhra Pradesh" {{ $employee->current_state == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                                <option value="Arunachal Pradesh" {{ $employee->current_state == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                                <option value="Assam" {{ $employee->current_state == 'Assam' ? 'selected' : '' }}>Assam</option>
                                <option value="Bihar" {{ $employee->current_state == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                                <option value="Chhattisgarh" {{ $employee->current_state == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                                <option value="Delhi" {{ $employee->current_state == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                <option value="Goa" {{ $employee->current_state == 'Goa' ? 'selected' : '' }}>Goa</option>
                                <option value="Gujarat" {{ $employee->current_state == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                                <option value="Haryana" {{ $employee->current_state == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                                <option value="Himachal Pradesh" {{ $employee->current_state == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                                <option value="Karnataka" {{ $employee->current_state == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                                <option value="Kerala" {{ $employee->current_state == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                                <option value="Maharashtra" {{ $employee->current_state == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                <option value="Punjab" {{ $employee->current_state == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                                <option value="Rajasthan" {{ $employee->current_state == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                                <option value="Tamil Nadu" {{ $employee->current_state == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                                <option value="Uttar Pradesh" {{ $employee->current_state == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                                <option value="West Bengal" {{ $employee->current_state == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                            </select>
                        </div>
                    </div>
                    <div class="edit-icon-small" onclick="toggleEdit('current-address')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#007bff">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                    </div>
                </div>

                <div class="address-section">
                    <h4>Permanent Address</h4>
                    <div id="permanent-address-display">
                        <div class="address-line">{{ $employee->permanent_address_line1 }}</div>
                        @if($employee->permanent_address_line2)
                        <div class="address-line">{{ $employee->permanent_address_line2 }}</div>
                        @endif
                        <div class="address-line">{{ $employee->permanent_city }}</div>
                        <div class="address-line">{{ $employee->permanent_state }}</div>
                    </div>
                    <div id="permanent-address-edit" style="display: none;">
                        <div class="form-group">
                            <input type="text" name="permanent_address_line1" value="{{ $employee->permanent_address_line1 }}" class="form-input" placeholder="Line 1" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="permanent_address_line2" value="{{ $employee->permanent_address_line2 }}" class="form-input" placeholder="Line 2">
                        </div>
                        <div class="form-group">
                            <input type="text" name="permanent_city" value="{{ $employee->permanent_city }}" class="form-input" placeholder="City" required>
                        </div>
                        <div class="form-group">
                            <select name="permanent_state" class="form-select" required>
                                <option value="">Select State</option>
                                <option value="Andhra Pradesh" {{ $employee->permanent_state == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                                <option value="Arunachal Pradesh" {{ $employee->permanent_state == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                                <option value="Assam" {{ $employee->permanent_state == 'Assam' ? 'selected' : '' }}>Assam</option>
                                <option value="Bihar" {{ $employee->permanent_state == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                                <option value="Chhattisgarh" {{ $employee->permanent_state == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                                <option value="Delhi" {{ $employee->permanent_state == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                                <option value="Goa" {{ $employee->permanent_state == 'Goa' ? 'selected' : '' }}>Goa</option>
                                <option value="Gujarat" {{ $employee->permanent_state == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                                <option value="Haryana" {{ $employee->permanent_state == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                                <option value="Himachal Pradesh" {{ $employee->permanent_state == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                                <option value="Karnataka" {{ $employee->permanent_state == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                                <option value="Kerala" {{ $employee->permanent_state == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                                <option value="Maharashtra" {{ $employee->permanent_state == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                                <option value="Punjab" {{ $employee->permanent_state == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                                <option value="Rajasthan" {{ $employee->permanent_state == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                                <option value="Tamil Nadu" {{ $employee->permanent_state == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                                <option value="Uttar Pradesh" {{ $employee->permanent_state == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                                <option value="West Bengal" {{ $employee->permanent_state == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                            </select>
                        </div>
                    </div>
                    <div class="edit-icon-small" onclick="toggleEdit('permanent-address')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="#007bff">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Save Button (Hidden by default) -->
            <div id="save-section" style="display: none;">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-secondary" onclick="cancelEdit()">Cancel</button>
            </div>
        </form>

       <!-- Logout Button -->
<form action="{{ route('employee.logout') }}" method="POST" style="margin-top: 20px;" onsubmit="triggerLogout()">
    @csrf
    <button type="submit" class="btn btn-secondary">Logout</button>
</form>

<script>
    // jab logout button click hoga tab ye chalega
    function triggerLogout() {
        localStorage.setItem("logout-event", Date.now());
    }

    // agar kisi dusre tab me logout hota hai to ye turant redirect karega
    window.addEventListener("storage", function(event) {
        if (event.key === "logout-event") {
            window.location.href = "{{ route('employee.login') }}";
        }
    });
</script>

    </div>
</div>

@push('scripts')
<script>
let isEditing = false;
let qualificationCount = {{ count($employee->qualifications) }};
let experienceCount = {{ count($employee->experiences) }};

// Profile picture preview
document.getElementById('profile_picture').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profilePreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
        showSaveSection();
    }
});

// Toggle edit for different sections
function toggleEdit(section) {
    const displayElement = document.getElementById(section + '-display');
    const editElement = document.getElementById(section + '-edit');
    
    if (displayElement.style.display === 'none') {
        displayElement.style.display = 'block';
        editElement.style.display = 'none';
        checkEditingState();
    } else {
        displayElement.style.display = 'none';
        editElement.style.display = 'block';
        showSaveSection();
    }
}

// Toggle edit for profile fields
document.querySelectorAll('.editable').forEach(element => {
    element.addEventListener('click', function() {
        const field = this.getAttribute('data-field');
        const input = document.querySelector(`input[name="${field}"]`);
        
        if (this.style.display !== 'none') {
            this.style.display = 'none';
            input.style.display = 'block';
            input.focus();
            showSaveSection();
        }
    });
});

function showSaveSection() {
    document.getElementById('save-section').style.display = 'block';
    isEditing = true;
}

function checkEditingState() {
    const qualificationsEdit = document.getElementById('qualifications-edit').style.display;
    const experiencesEdit = document.getElementById('experiences-edit').style.display;
    const currentAddressEdit = document.getElementById('current-address-edit').style.display;
    const permanentAddressEdit = document.getElementById('permanent-address-edit').style.display;
    
    if (qualificationsEdit === 'none' && experiencesEdit === 'none' && 
        currentAddressEdit === 'none' && permanentAddressEdit === 'none') {
        const hasHiddenInputs = Array.from(document.querySelectorAll('.editable')).some(el => el.style.display === 'none');
        if (!hasHiddenInputs) {
            document.getElementById('save-section').style.display = 'none';
            isEditing = false;
        }
    }
}

function cancelEdit() {
    // Reload page to reset all changes
    window.location.reload();
}

function addQualification() {
    qualificationCount++;
    const container = document.querySelector('#qualifications-edit');
    const addButton = container.querySelector('.btn-add');
    
    const div = document.createElement('div');
    div.className = 'dynamic-field';
    div.innerHTML = `
        <input type="text" name="qualifications[]" class="form-input" placeholder="Qualification ${qualificationCount}" required>
        <button type="button" class="btn-remove" onclick="removeField(this)">Remove</button>
    `;
    
    container.insertBefore(div, addButton);
    updateRemoveButtons('#qualifications-edit');
}

function addExperience() {
    experienceCount++;
    const container = document.querySelector('#experiences-edit');
    const addButton = container.querySelector('.btn-add');
    
    const div = document.createElement('div');
    div.className = 'dynamic-field';
    div.innerHTML = `
        <input type="text" name="experiences[]" class="form-input" placeholder="Experience ${experienceCount}" required>
        <button type="button" class="btn-remove" onclick="removeField(this)">Remove</button>
    `;
    
    container.insertBefore(div, addButton);
    updateRemoveButtons('#experiences-edit');
}

function removeField(button) {
    const container = button.closest('.dynamic-field').parentNode;
    button.closest('.dynamic-field').remove();
    updateRemoveButtons('#' + container.id);
}

function updateRemoveButtons(containerSelector) {
    const container = document.querySelector(containerSelector);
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

// AJAX Form Submission
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("employee.profile.update") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Profile updated successfully!');
            window.location.reload();
        } else {
            alert('Error updating profile. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating profile. Please try again.');
    });
});

// Initialize remove button visibility
document.addEventListener('DOMContentLoaded', function() {
    updateRemoveButtons('#qualifications-edit');
    updateRemoveButtons('#experiences-edit');
});
</script>
@endpush
@endsection