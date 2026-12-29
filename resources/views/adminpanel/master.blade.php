<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Student Management System')</title>

        {{-- Theme color --}}
        <meta name="theme-color" content="#ffffff">

        {{-- Google Font --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">

        {{-- Bootstrap Icons --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

        {{-- OverlayScrollbars CSS --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">

        {{-- AdminLTE 4 CSS --}}
        <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.css') }}">

        {{-- Vite CSS and JS --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('styles')
        <style>
            .dashboard-heading {
                font-size: 28px;
                font-weight: 550;
            }
        </style>
    </head>

    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

        <div class="app-wrapper">

            {{-- Navbar --}}
            @include('adminpanel.include.header')

            {{-- Sidebar --}}
            @include('adminpanel.include.sidebar')

            {{-- Main Content --}}
            <main class="app-main">

                {{-- Page Header --}}
                <div class="app-content-header">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <h2 class="mb-0 dashboard-heading">
                                    @yield('page-heading', 'Dashboard')
                                </h2>
                            </div>

                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item">
                                        <a href="{{ url('/dashboard') }}">Home</a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        @yield('page-heading', 'Dashboard')
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page Content --}}
                <div class="app-content">
                    <div class="container-fluid">

                        @yield('content')

                    </div>
                </div>

            </main>

            {{-- Footer --}}
            @include('adminpanel.include.footer')

        </div>

        {{-- Bootstrap Toast Container --}}
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
            <div id="appToast" class="toast align-items-center border-0" role="alert"
                aria-live="assertive" aria-atomic="true">
        
                <div class="d-flex">
                    <div class="toast-body" id="appToastMessage">
                        Notification message
                    </div>
        
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast" aria-label="Close">
                    </button>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

        {{-- OverlayScrollbars JS --}}
        <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>

        {{-- Bootstrap 5 JS --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

        {{-- AdminLTE 4 JS --}}
        <script src="{{ asset('adminlte/js/adminlte.js') }}"></script>

        {{-- OverlayScrollbars Initialization --}}
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const sidebarWrapper = document.querySelector('.sidebar-wrapper');

                if (sidebarWrapper && typeof OverlayScrollbars !== 'undefined') {
                    OverlayScrollbars(sidebarWrapper, {
                        scrollbars: {
                            theme: 'os-theme-light', autoHide: 'leave', clickScroll: true
                        }
                    });
                }
            });
        </script>

        <script>
            window.showToast = function (message, type = 'success') {
        
                const toastElement = document.getElementById('appToast');
                const toastMessage = document.getElementById('appToastMessage');
        
                if (!toastElement || !toastMessage) return;
        
                // Remove previous colors
                toastElement.classList.remove(
                    'text-bg-success',
                    'text-bg-danger',
                    'text-bg-warning',
                    'text-bg-info'
                );
        
                // Set toast color
                const colors = {
                    success: 'text-bg-success',
                    error: 'text-bg-danger',
                    danger: 'text-bg-danger',
                    warning: 'text-bg-warning',
                    info: 'text-bg-info'
                };
        
                toastElement.classList.add(colors[type] || colors.success);
                toastMessage.textContent = message;
        
                // Show toast
                const toast = bootstrap.Toast.getOrCreateInstance(toastElement, {
                    delay: 3500
                });
        
                toast.show();
            };
        </script>
        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    showToast(@json(session('success')), 'success');
                });
            </script>
            @endif
            
            @if(session('error'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        showToast(@json(session('error')), 'error');
                    });
                </script>
            @endif
            
            @if(session('warning'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        showToast(@json(session('warning')), 'warning');
                    });
                </script>
            @endif
            
            @if(session('info'))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        showToast(@json(session('info')), 'info');
                    });
                </script>
            @endif
    
        @stack('scripts')

    </body>
</html>