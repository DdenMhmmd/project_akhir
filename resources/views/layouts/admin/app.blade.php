<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Dashboard') - Sympus Admin</title>

    <!-- Material Icons & Fonts -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">

    <style>
        :root {
            --primary: #a04100;
            --primary-dark: #ff6b00;
            --primary-light: #fff0e6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --border-radius: 12px;
            --card-shadow: 0 4px 12px rgba(0,0,0,0.02);
            --transition: all 0.2s ease;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light);
            color: var(--dark);
            overflow-x: hidden;
        }

        .container-scroller {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        .page-body-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--light);
            min-width: 0;
            width: 100%;
        }

        .main-panel {
            flex: 1;
            padding: 24px 32px;
            transition: var(--transition);
            width: 100%;
            margin-left: 0;
        }

        @media (min-width: 769px) {
            .container-scroller {
                padding-left: var(--sidebar-width);
            }
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: var(--sidebar-width);
                z-index: 1000;
            }
            .navbar {
                left: var(--sidebar-width);
                width: calc(100% - var(--sidebar-width));
            }
        }

        .alert {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: #f0fdf4;
            border-color: #86efac;
            color: #166534;
        }

        .alert-error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .settings-panel {
            position: fixed;
            right: -300px;
            top: 0;
            width: 300px;
            height: 100vh;
            background: white;
            box-shadow: -2px 0 15px rgba(0,0,0,0.03);
            transition: var(--transition);
            z-index: 9999;
            padding: 24px;
            border-left: 1px solid #eef2f6;
        }

        .settings-panel.open {
            right: 0;
        }

        .settings-close {
            position: absolute;
            top: 20px;
            right: 20px;
            cursor: pointer;
            font-size: 20px;
            color: var(--gray);
        }

        .settings-close:hover {
            color: var(--dark);
        }

        .settings-heading {
            font-weight: 600;
            color: var(--dark);
            margin: 20px 0 12px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar-bg-options {
            display: flex;
            align-items: center;
            padding: 8px 12px;
            margin: 4px 0;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .sidebar-bg-options:hover {
            background: var(--light);
        }

        .sidebar-bg-options.selected {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .img-ss {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            margin-right: 12px;
        }

        .color-tiles {
            display: flex;
            gap: 12px;
        }

        .tiles {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid transparent;
        }

        .tiles:hover {
            transform: scale(1.05);
        }

        .tiles.light {
            background: white;
            border-color: #e2e8f0;
        }

        .tiles.dark {
            background: var(--dark);
            border-color: var(--gray);
        }

        @media (max-width: 768px) {
            .container-scroller {
                padding-left: 0;
            }
            .main-panel {
                padding: 16px;
            }
        }

        /* ========== THEMA ORANGE (OVERRIDE) ========== */
        .btn-create,
        .btn-filter,
        .btn-submit,
        .btn-primary,
        .pagination .active,
        .page-num.active,
        .kinetic-gradient {
            background: linear-gradient(135deg, #a04100 0%, #ff6b00 100%) !important;
            background-color: #a04100 !important;
            border-color: #a04100 !important;
        }

        .btn-create:hover,
        .btn-filter:hover,
        .btn-submit:hover,
        .btn-primary:hover {
            background: #ff6b00 !important;
            box-shadow: 0 4px 12px rgba(160,65,0,0.3) !important;
        }

        .stat-icon.bg-primary-light {
            background: #fff0e6 !important;
            color: #a04100 !important;
        }

        .filter-select:focus,
        .search-input:focus,
        .form-control:focus {
            border-color: #ff6b00 !important;
            box-shadow: 0 0 0 3px rgba(255,107,0,0.1) !important;
        }

        .btn-reset:hover,
        .btn-export:hover,
        .pagination-btn:hover {
            border-color: #ff6b00 !important;
            color: #a04100 !important;
        }

        .action-btn.view-btn,
        .action-btn.edit-btn {
            background: #fff0e6 !important;
            color: #a04100 !important;
        }

        .action-btn.view-btn:hover,
        .action-btn.edit-btn:hover {
            background: #a04100 !important;
            color: white !important;
        }

        .status-badge.status-pending,
        .jenis-badge[style*="background: #fffbeb"],
        .type-badge[style*="background: #fffbeb"] {
            background: #fff0e6 !important;
            color: #a04100 !important;
        }

        .text-primary {
            color: #a04100 !important;
        }

        .bg-primary-light {
            background-color: #fff0e6 !important;
        }

        .sidebar .nav-item:hover {
            background: #fff0e6 !important;
            color: #a04100 !important;
        }

        .sidebar .nav-item.active {
            background: linear-gradient(135deg, #a04100 0%, #ff6b00 100%) !important;
            color: white !important;
        }

        .sidebar .nav-item.active .nav-icon svg,
        .sidebar .nav-item.active .nav-label {
            color: white !important;
            stroke: white !important;
        }

        .sidebar .nav-item:hover .nav-icon svg,
        .sidebar .nav-item:hover .nav-label {
            color: #a04100 !important;
            stroke: #a04100 !important;
        }

        .sidebar-footer .btn-logout {
            background: transparent;
            border: 1px solid #e2e8f0;
            color: #64748b;
            padding: 10px 16px;
            border-radius: 10px;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .sidebar-footer .btn-logout:hover {
            background: #fff0e6 !important;
            border-color: #a04100 !important;
            color: #a04100 !important;
        }

        .sidebar-footer .btn-logout .material-icons {
            font-size: 20px;
        }

        .navbar .dropdown-toggle:hover {
            background: #fff0e6 !important;
            color: #a04100 !important;
        }

        .navbar .dropdown-header .badge {
            background: #fff0e6 !important;
            color: #a04100 !important;
        }

        .dropdown-footer a {
            color: #a04100 !important;
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="container-scroller">
        @include('layouts.admin.sidebar')

        <div class="container-fluid page-body-wrapper">
            <div id="theme-settings" class="settings-panel">
                <i class="settings-close mdi mdi-close"></i>
                <p class="settings-heading">Sidebar Skins</p>
                <div class="sidebar-bg-options selected" id="sidebar-default-theme">
                    <div class="img-ss" style="background: white; border: 1px solid #e2e8f0;"></div>
                    Default
                </div>
                <div class="sidebar-bg-options" id="sidebar-dark-theme">
                    <div class="img-ss" style="background: var(--dark);"></div>
                    Dark
                </div>

                <p class="settings-heading mt-4">Header Skins</p>
                <div class="color-tiles">
                    <div class="tiles light"></div>
                    <div class="tiles dark"></div>
                </div>
            </div>

            @include('layouts.admin.navbar')

            <div class="main-panel">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="material-icons" style="font-size: 20px;">check_circle</i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <i class="material-icons" style="font-size: 20px;">error</i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </div>
        </div>
    </div>

    <!-- Vendor Scripts -->
    <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('assets/vendors/flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('assets/vendors/flot/jquery.flot.categories.js') }}"></script>
    <script src="{{ asset('assets/vendors/flot/jquery.flot.fillbetween.js') }}"></script>
    <script src="{{ asset('assets/vendors/flot/jquery.flot.stack.js') }}"></script>
    <script src="{{ asset('assets/vendors/flot/jquery.flot.pie.js') }}"></script>

    <!-- Custom Scripts -->
    <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('assets/js/misc.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>

    @stack('scripts')
</body>
</html>
