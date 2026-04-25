<!DOCTYPE html>
<html>
    <head>
        <title>Employee & Leave Management System</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="#">Employee & Leave Management System</a>

                <div>
                    <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">Employees</a>
                    <a href="{{ url('leave/apply') }}" class="btn btn-light btn-sm">Apply Leave</a>
                    <a href="{{ url('admin/leaves') }}" class="btn btn-light btn-sm">Admin</a>
                </div>
            </div>
        </nav>

        <div class="container mt-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </div>
    </body>
</html>
