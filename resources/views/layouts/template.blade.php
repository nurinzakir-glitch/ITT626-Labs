<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Admin Dashboard')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Fonts --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
          crossorigin="anonymous">

    {{-- Overlay Scrollbars --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
          crossorigin="anonymous">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
          crossorigin="anonymous">

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.css') }}">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    {{-- Header --}}
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            {{-- Left Navbar --}}
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <a href="{{ route('dashboard') }}" class="nav-link">Home</a>
                </li>
            </ul>

            {{-- Right Navbar --}}
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>

        </div>
    </nav>

    {{-- Sidebar --}}
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link">
                <img src="{{ asset('admin/dist/assets/img/AdminLTELogo.png') }}"
                     alt="AdminLTE Logo"
                     class="brand-image opacity-75 shadow">

                <span class="brand-text fw-light">Student System</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="navigation"
                    aria-label="Main navigation"
                    data-accordion="false"
                    id="navigation">

                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="nav-icon bi bi-speedometer"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    {{-- Student Management --}}
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-people-fill"></i>
                            <p>
                                Student Management
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('students.index') }}" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>List Students</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('students.create') }}" class="nav-link">
                                    <i class="nav-icon bi bi-circle"></i>
                                    <p>Add Student</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Subjects --}}
                    <li class="nav-item">
                        <a href="{{ route('subjects.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-book"></i>
                            <p>Subjects</p>
                        </a>
                    </li>

                    {{-- Halls --}}
                    <li class="nav-item">
                        <a href="{{ route('halls.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-building"></i>
                            <p>Halls</p>
                        </a>
                    </li>

                    {{-- Days --}}
                    <li class="nav-item">
                        <a href="{{ route('days.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-calendar-week"></i>
                            <p>Days</p>
                        </a>
                    </li>

                    {{-- Lecturer Groups --}}
                    <li class="nav-item">
                        <a href="{{ route('groups.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-person-workspace"></i>
                            <p>Lecturer Groups</p>
                        </a>
                    </li>

                    {{-- Timetables --}}
                    <li class="nav-item">
                        <a href="{{ route('timetables.index') }}" class="nav-link">
                            <i class="nav-icon bi bi-table"></i>
                            <p>Timetables</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">@yield('page-title', 'Dashboard')</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="app-footer">
        <strong>Student Management System</strong>
    </footer>

</div>

{{-- Overlay Scrollbars --}}
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"></script>

{{-- Popper --}}
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous"></script>

{{-- Bootstrap --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>

{{-- AdminLTE --}}
<script src="{{ asset('admin/dist/js/adminlte.js') }}"></script>

</body>
</html>