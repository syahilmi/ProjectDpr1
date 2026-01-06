<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Product App')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-custom {
            background-color: #0d6efd;
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #ffffff;
        }
        .navbar-custom .nav-link:hover {
            color: #e2e6ea;
        }
        .content-wrapper {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('produk.index') }}">
            Product Management
        </a>
        <div>
            <a href="{{ route('produk.index') }}" class="nav-link d-inline">
                Products
            </a>
            <a href="{{ route('produk.create') }}" class="nav-link d-inline">
                Create
            </a>
        </div>
    </div>
</nav>

<!-- Content -->
<div class="container">
    <div class="content-wrapper">
        @yield('content')
    </div>
</div>

</body>
</html>
