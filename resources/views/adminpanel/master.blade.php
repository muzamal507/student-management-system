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

        {{-- AdminLTE Toast Container --}}
        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
            <div id="appToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <i id="appToastIcon" class="bi bi-bell-fill me-2" aria-hidden="true"></i>
                    <strong class="me-auto" id="appToastTitle">AdminLTE</strong>
                    <small class="text-body-secondary" id="appToastTime">1 mins ago</small>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close">
                    </button>
                </div>
                <div class="toast-body" id="appToastMessage">
                    Notification message
                </div>
            </div>
        </div>

        {{-- AdminLTE Confirmation Modal --}}
        <div class="modal fade" id="confirmationModal" tabindex="-1" saria-labelledby="confirmationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmationModalLabel">
                            <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                            Confirm Action
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body" id="confirmationMessage">
                        Are you sure you want to continue?
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="button" class="btn btn-danger" id="confirmActionBtn">
                            Yes, Continue
                        </button>
                    </div>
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
                const toastTitle = document.getElementById('appToastTitle');
                const toastIcon = document.getElementById('appToastIcon');
                const toastTime = document.getElementById('appToastTime');

                if (!toastElement || !toastMessage) return;

                // Toast configurations
                const configurations = {
                    success: {
                        title: 'Success',
                        icon: 'bi bi-check-circle-fill text-success'
                    },

                    error: {
                        title: 'Error',
                        icon: 'bi bi-x-circle-fill text-danger'
                    },

                    danger: {
                        title: 'Error',
                        icon: 'bi bi-x-circle-fill text-danger'
                    },

                    warning: {
                        title: 'Warning',
                        icon: 'bi bi-exclamation-triangle-fill text-warning'
                    },

                    info: {
                        title: 'Information',
                        icon: 'bi bi-info-circle-fill text-info'
                    }
                };

                const config = configurations[type] || configurations.success;

                // Set title, icon and message
                toastTitle.textContent = config.title;
                toastIcon.className = config.icon + ' me-2';
                toastMessage.textContent = message;
                toastTime.textContent = 'Just now';

                // Show Toast
                const toast = bootstrap.Toast.getOrCreateInstance(toastElement, {
                    delay: 2000,
                    autohide: true
                });

                toast.show();
            };

            window.showConfirm = function (message, callback, buttonText = 'Yes, Continue') {

                const modalElement = document.getElementById('confirmationModal');
                const messageElement = document.getElementById('confirmationMessage');
                const confirmButton = document.getElementById('confirmActionBtn');

                messageElement.textContent = message;
                confirmButton.textContent = buttonText;
                const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

                // Remove previous click handlers
                confirmButton.onclick = function () {
                    modal.hide();
                    if (typeof callback === 'function') {
                        callback();
                    }
                };

                modal.show();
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