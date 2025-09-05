@extends('layouts.app')

@section('title', 'Welcome - Employee Management System')

@section('content')
<div class="simple-welcome-container">
    <h1>Employee Management System</h1>
    
    <div class="welcome-options">
      
        <div class="option-section">
            <h2>Employee</h2>
            <div class="button-group">
                <a href="{{ route('employee.login') }}" class="btn">Login</a>
                <a href="{{ route('employee.register') }}" class="btn">Registration</a>
            </div>
        </div>

        
        <div class="option-section">
            <h2>Admin</h2>
            <a href="{{ route('admin.login') }}" class="btn btn-admin">Login</a>
        </div>
    </div>
</div>

<style>
.simple-welcome-container {
    text-align: center;
    padding: 50px 30px;
}

.simple-welcome-container h1 {
    font-size: 32px;
    color: #333;
    margin-bottom: 50px;
    font-weight: 600;
}

.welcome-options {
    display: flex;
    justify-content: center;
    gap: 80px;
    flex-wrap: wrap;
}

.option-section {
    text-align: center;
}

.option-section h2 {
    font-size: 20px;
    color: #555;
    margin-bottom: 20px;
    font-weight: 500;
}

.button-group {
    display: flex;
    gap: 15px;
    flex-direction: column;
}

.btn {
    padding: 12px 30px;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    transition: all 0.3s ease;
    min-width: 120px;
    display: inline-block;
}

.btn:hover {
    background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.btn-admin {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.btn-admin:hover {
    background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .welcome-options {
        flex-direction: column;
        gap: 40px;
    }
    
    .simple-welcome-container h1 {
        font-size: 24px;
        margin-bottom: 40px;
    }
    
    .button-group {
        flex-direction: row;
        justify-content: center;
    }
}
</style>
@endsection