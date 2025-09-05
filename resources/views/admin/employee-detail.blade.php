
@extends('layouts.app')

@section('title', 'Employee Details - Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h2>Employee Details</h2>
        <div class="admin-actions">
            <a href="{{ route('admin.employees') }}" class="btn-back">← Back to List</a>
    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;" onsubmit="triggerAdminLogout()">
    @csrf
    <button type="submit" class="btn-logout">Log Out</button>
</form>

<script>
    // jab admin logout kare to localStorage me event set hua
    function triggerAdminLogout() {
        localStorage.setItem("admin-logout-event", Date.now());
    }

    // dusre tab me listen karo aur auto redirect kiya
    window.addEventListener("storage", function(event) {
        if (event.key === "admin-logout-event") {
            window.location.href = "{{ route('admin.login') }}";
        }
    });
</script>

        </div>
    </div>

    <div class="profile-card">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-picture-container">
                @if($employee->profile_picture)
                    <img src="{{ asset('storage/' . $employee->profile_picture) }}" alt="Profile Picture" class="profile-picture">
                @else
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxjaXJjbGUgY3g9IjUwIiBjeT0iNTAiIHI9IjUwIiBmaWxsPSIjRTVFNUU1Ii8+CjxjaXJjbGUgY3g9IjUwIiBjeT0iNDAiIHI9IjE1IiBmaWxsPSIjOTk5OTk5Ii8+CjxwYXRoIGQ9Ik0zMCA3MkMzMCA2MCAzOC4zNiA2MCA1MCA2MEM2MS42NCA2MCA3MCA2MCA3MCA3MlY4MEgzMFY3MloiIGZpbGw9IiM5OTk5OTkiLz4KPHN2Zz4K" alt="Profile Picture" class="profile-picture">
                @endif
            </div>
            <div class="profile-info">
                <h3 class="profile-name">{{ $employee->full_name }}</h3>
                <p class="profile-email">{{ $employee->email }}</p>
                <p class="profile-dob">DOB: {{ \Carbon\Carbon::parse($employee->date_of_birth)->format('j M Y') }}</p>
            </div>
        </div>

        <!-- Qualifications and Experiences -->
        <div class="info-grid">
            <div class="info-section">
                <h4>Qualifications</h4>
                @forelse($employee->qualifications as $qualification)
                <div class="info-item">{{ $qualification->qualification }}</div>
                @empty
                <div class="no-data">No qualifications added</div>
                @endforelse
            </div>

            <div class="info-section">
                <h4>Experiences</h4>
                @forelse($employee->experiences as $experience)
                <div class="info-item">{{ $experience->experience }}</div>
                @empty
                <div class="no-data">No experiences added</div>
                @endforelse
            </div>
        </div>

        <!-- Address Information -->
        <div class="address-grid">
            <div class="address-section">
                <h4>Current Address</h4>
                <div class="address-line">{{ $employee->current_address_line1 }}</div>
                @if($employee->current_address_line2)
                <div class="address-line">{{ $employee->current_address_line2 }}</div>
                @endif
                <div class="address-line">{{ $employee->current_city }}</div>
                <div class="address-line">{{ $employee->current_state }}</div>
            </div>

            <div class="address-section">
                <h4>Permanent Address</h4>
                <div class="address-line">{{ $employee->permanent_address_line1 }}</div>
                @if($employee->permanent_address_line2)
                <div class="address-line">{{ $employee->permanent_address_line2 }}</div>
                @endif
                <div class="address-line">{{ $employee->permanent_city }}</div>
                <div class="address-line">{{ $employee->permanent_state }}</div>
            </div>
        </div>
    </div>
</div>
@endsection