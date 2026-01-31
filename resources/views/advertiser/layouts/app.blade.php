<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | {{ env('APP_NAME') }}</title>
    <link rel="icon" type="image/x-icon" href="/admin/assets/img/favicon/favicon.ico" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />
        
    <link rel="stylesheet" href="/admin/assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="/admin/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="/admin/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="/admin/assets/css/custom.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="/admin/assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Flatpickr CSS-->
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <!-- Dropzone.js CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" rel="stylesheet">

    <!--Select2 -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/libs/select2/select2.css') }}">

    <style>
        :root {
            --primaryColor:  #0166FF;
        }
        .bg-primary, .btn-primary, .progress-bar, .nav-pills .nav-link.active, .btn-outline-primary:hover {
            background-color: var(--primaryColor) !important;
        }
        .text-primary, .bg-menu-theme .menu-inner > .menu-item.active > .menu-link, .link-primary {
            color: var(--primaryColor) !important;
        }
       
    </style>

    @stack('styles')

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="/admin/assets/vendor/js/helpers.js"></script>

    <script src="/admin/assets/js/config.js"></script>
</head>

<body>

    <x-flash-message />

    <div class="d-lg-none d-block sticky-top bg-white zindex-5">
        @include('advertiser.layouts.mobile-top-nav')
    </div>
    <div class="layout-wrapper">
        <div class="layout-container">
            <div class="d-lg-block d-none">
                @include('advertiser.layouts.sidebar')
            </div>

            <!-- Content Area with Spacing -->
            <div class="layout-page d-flex flex-column pt-5 pb-5">
                <div class="content-wrapper flex-grow-1">
                    <!-- Content Area -->
                    <div class="container-xxl py-4">
                        @yield('content')
                    </div>

                    <!-- Desktop Footer -->
                    <div class="d-none d-lg-block">
                        @include('admin.layouts.footer')
                    </div>
                    <!-- Mobile Bottom Navbar (Sticky) -->
                    <div class="d-block d-xl-none fixed-bottom bg-white">
                        @include('advertiser.layouts.mobile-bottom-nav')
                    </div>
                </div>
            </div>
        </div>
        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="/admin/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="/admin/assets/vendor/libs/popper/popper.js"></script>
    <script src="/admin/assets/vendor/js/bootstrap.js"></script>
    <script src="/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="/admin/assets/vendor/js/menu.js"></script>
    <!-- endbuild -->    

    <!-- Main JS -->
    <script src="/admin/assets/js/main.js"></script>

    <script src="{{ asset('admin/assets/js/ui-toasts.js') }}"></script>

    <!-- Page JS -->
    <script src="/admin/assets/js/dashboards-analytics.js"></script>

    <script src="{{ asset('admin/assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('admin/assets/js/select2.js') }}"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

         $(document).ready(function() {
            $('.togglePassword').on('click', function() {
                var passwordInput = $(this).closest('.input-group').find('.password');
                var icon = $(this).find('i');
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('bx-hide').addClass('bx-show');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('bx-show').addClass('bx-hide');
                }
            });
        });


        function generateUsername(fullName) {
            return fullName.toLowerCase().replace(/[^a-z0-9\s]/g, "").replace(/\s+/g, "_");
        }

        function clearError(target, message) {
            $(target).addClass('d-none').text('');
        }

        function showError(target, message) {
            $(target).removeClass('d-none').text('').text(message);
        }

        function disableBtn(target) {
            $(target).attr('disabled', true);
        }

        function enableBtn(target) {
            $(target).attr('disabled', false);
        }
    </script>
    <script>
        function fetchNotificationCount() {
            $.ajax({
                url: "{{ route('notifications.count') }}",
                method: "GET",
                success: function(response) {
                    let notificationcount = response.data.count;
                    if (notificationcount > 0) {
                        $('#notificationCount').text(notificationcount).removeClass('d-none');
                    } else {
                        $('#notificationCount').text(0).addClass('d-none');
                    }
                },
                error: function() {
                    console.error("Failed to fetch notification count.");
                }
            });
        }

        fetchNotificationCount();
        setInterval(fetchNotificationCount, 5000);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    @stack('scripts')
</body>

</html>
