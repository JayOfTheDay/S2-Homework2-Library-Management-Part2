<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') · RUPP Library</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background: #f6f7f9; }
        .navbar .nav-link { color: rgba(255, 255, 255, .7); }
        .navbar .nav-link:hover,
        .navbar .nav-link.active { color: #fff; }
        .page-title { font-weight: 600; }
        .page-title .badge { font-size: .8rem; vertical-align: middle; }
        .table thead th { font-size: .85rem; font-weight: 600; white-space: nowrap; }
        .table td { font-size: .9rem; }
        .badge-category { background: #f1f3f5; color: #212529; border: 1px solid #dee2e6; font-weight: 600; }
        .btn-icon { width: 2rem; height: 2rem; padding: 0; display: inline-flex; align-items: center; justify-content: center; }
        .pagination {
            --bs-pagination-color: #198754;
            --bs-pagination-hover-color: #146c43;
            --bs-pagination-focus-color: #146c43;
            --bs-pagination-active-bg: #198754;
            --bs-pagination-active-border-color: #198754;
            margin-bottom: 0;
        }
        .form-label .required { color: #dc3545; }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}">
            <i class="bi bi-book-half"></i> RUPP Library
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('about')) active @endif" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('books.*')) active @endif" href="{{ route('books.index') }}">Books</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('members.*')) active @endif" href="{{ route('members.index') }}">Members</a>
                </li>
            </ul>
            <a href="{{ route('books.create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-lg"></i> New book
            </a>
        </div>
    </div>
</nav>

<main class="flex-grow-1 py-4">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="py-3 bg-white border-top text-center small text-body-secondary">
    Web &amp; Cloud Technology | Faculty of Engineering, RUPP
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
