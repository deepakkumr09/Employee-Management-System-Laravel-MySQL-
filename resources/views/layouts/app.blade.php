<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Employee Management System')</title>

    <!-- Cache Control -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <div id="app">
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    @if(Auth::guard('web')->check())
        window.addEventListener("storage", function(event) {
            if(event.key === "employee-logout-event") {
                window.location.href = "{{ route('employee.login') }}";
            }
        });
    @elseif(Auth::guard('admin')->check())
        window.addEventListener("storage", function(event) {
            if(event.key === "admin-logout-event") {
                window.location.href = "{{ route('admin.login') }}";
            }
        });
    @endif

        // Force reload if back-forward cache used
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
