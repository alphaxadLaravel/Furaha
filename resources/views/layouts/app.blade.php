<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{  asset('assets/images/fav.png') }}">
    <link rel="shortcut icon" href="{{asset('assets/images/fav.png')}}">
    {{-- Preload Tabler icon font for faster icon display --}}
    <link rel="preload" href="{{ asset('assets/css/fonts/tabler-icons3648.woff2') }}?v3.33.0" as="font" type="font/woff2" crossorigin>
    <link href="{{asset('assets/css/vendors.min.css')}}" rel="stylesheet" type="text/css">
    {{-- font-display:swap so icons show immediately instead of invisible until font loads --}}
    <style>@font-face{font-family:"tabler-icons";font-style:normal;font-weight:400;font-display:swap;src:url("{{ asset('assets/css/fonts/tabler-icons3648.woff2') }}?v3.33.0") format("woff2")}</style>
    <script src="{{asset('assets/js/config.js')}}"></script>
    <link href="{{asset('assets/css/app.min.css')}}" rel="stylesheet" type="text/css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
</head>

<body>
    <div class="wrapper">
        @include('layouts.sidebar')

        @include('layouts.header')

        <div class="content-page">

            <div class="container-fluid mb-4 pt-4">
                @yield('content')
            </div>

            @include('layouts.footer')

        </div>
    </div>

    {{-- Global delete confirmation modal (Bootstrap) --}}
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="deleteConfirmModalBody">
                    Are you sure you want to delete this item?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="deleteConfirmModalSubmit">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const buttons = document.querySelectorAll('[data-loading-text]');

            buttons.forEach(function(button) {
                const form = button.closest('form');

                if (form) {
                    form.addEventListener('submit', function(e) {
                        if (form.checkValidity()) {
                            button.disabled = true;
                            button.innerHTML =
                                `<img src="{{ asset('assets/images/fast.svg') }}" alt="Loading..." class="me-2"> ` +
                                button.dataset.loadingText;
                        }
                    });
                }
            });
        });

        // Logout function
        // function handleLogout() {
        //     if (confirm('Are you sure you want to logout?')) {
        //         window.location.href = '#';
        //     }
        // }

        // Dark mode toggle. Admin defaults to light mode so full light styles load; user can still toggle dark per session.
        document.addEventListener('DOMContentLoaded', function() {
            // Always start in light mode (do not restore dark from cookie) so admin styles display correctly
            document.body.classList.remove('admin-dark');
            var btn = document.getElementById('light-dark-mode');
            if (btn) {
                btn.addEventListener('click', function() {
                    document.body.classList.toggle('admin-dark');
                    var isDark = document.body.classList.contains('admin-dark');
                    document.cookie = 'admin_dark_mode=' + (isDark ? '1' : '0') + ';path=/;max-age=31536000';
                });
            }
        });

    </script>

    <script src="{{asset('assets/js/vendors.min.js')}}"></script>
    <script src="{{asset('assets/js/app.js')}}"></script>
    <script src="{{asset('assets/js/pages/dashboard.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        window.__flash = {
            success: @json(session('success')),
            error: @json(session('error')),
            errors: @json($errors->any() ? $errors->all() : [])
        };
    </script>
    <script>
        (function() {
            toastr.options = {
                positionClass: 'toast-top-right',
                timeOut: 4500,
                closeButton: true,
                progressBar: true,
                newestOnTop: true
            };
            if (window.__flash.success) toastr.success(window.__flash.success);
            if (window.__flash.error) toastr.error(window.__flash.error);
            if (window.__flash.errors && window.__flash.errors.length) {
                var msg = window.__flash.errors.length === 1 ? window.__flash.errors[0] : window.__flash.errors.join(' ');
                toastr.error(msg);
            }
        })();

        // Delete confirmation: Bootstrap modal instead of confirm()
        (function() {
            var body = document.getElementById('deleteConfirmModalBody');
            var modalEl = document.getElementById('deleteConfirmModal');
            var submitBtn = document.getElementById('deleteConfirmModalSubmit');
            if (!body || !modalEl || !submitBtn) return;
            document.body.addEventListener('click', function(e) {
                var trigger = e.target.closest('.btn-delete-confirm');
                if (!trigger) return;
                e.preventDefault();
                var form = trigger.closest('form');
                if (!form) return;
                window._deleteForm = form;
                body.textContent = trigger.getAttribute('data-confirm-message') || 'Are you sure you want to delete this item?';
                var Modal = window.bootstrap && window.bootstrap.Modal;
                if (Modal) {
                    var modal = Modal.getOrCreateInstance(modalEl);
                    modal.show();
                }
            });
            submitBtn.addEventListener('click', function() {
                if (window._deleteForm) {
                    window._deleteForm.submit();
                    window._deleteForm = null;
                }
            });
        })();
    </script>

    @stack('scripts')

</body>

</html>