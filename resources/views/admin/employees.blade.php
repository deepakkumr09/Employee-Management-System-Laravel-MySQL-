
@extends('layouts.app')

@section('title', 'Employee List - Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h2>Employee List</h2>
        <div class="admin-actions">
            <span>Hi, Deepak</span>
            <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;" onsubmit="triggerAdminLogout()">
    @csrf
    <button type="submit" class="btn-logout">Log Out</button>
</form>

<script>
    // jab admin logout kare to localStorage me event set kiya
    function triggerAdminLogout() {
        localStorage.setItem("admin-logout-event", Date.now());
    }

    // dusre tab me listen karo aur auto redirect 
    window.addEventListener("storage", function(event) {
        if (event.key === "admin-logout-event") {
            window.location.href = "{{ route('admin.login') }}";
        }
    });
</script>

        </div>
    </div>

    <div class="employees-table-container">
        <table class="employees-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Qualification</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                <tr>
                    <td>{{ $employee->full_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>
                        @if($employee->qualifications->count() > 0)
                            {{ $employee->qualifications->first()->qualification }}
                            @if($employee->qualifications->count() > 1)
                                +{{ $employee->qualifications->count() - 1 }}
                            @endif
                        @else
                            No qualifications
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.employee.view', $employee->id) }}" class="btn-view">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="no-data">No employees found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection