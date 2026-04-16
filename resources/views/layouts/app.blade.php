<head>
    <title>My App</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a href="/Students" class="navbar-brand fw-bold">My App</a>
            <div class="navbar-nav">
                <a href="/students" class="nav-link text-light fs-6">Students List</a>
                <a href="/students/create" class="nav-link text-light fs-6">Add Student</a>
            </div>
        </div>
    </nav>
    <div class="container">
        @yield('content')
    </div>
</body>