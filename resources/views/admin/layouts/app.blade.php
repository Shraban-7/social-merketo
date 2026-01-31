<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>@yield('title') | {{ env('APP_NAME') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/admin/assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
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

    @stack('styles')

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="/admin/assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="/admin/assets/js/config.js"></script>
</head>

<body>

    <x-flash-message />

    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            @include('admin.layouts.sidebar')

            <div class="layout-page">

                @include('admin.layouts.navbar')

                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 py-3">
                        @yield('content')
                    </div>

                    @include('admin.layouts.footer')

                    <div class="content-backdrop fade"></div>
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

    <!-- Vendors JS -->
    <script src="/admin/assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="/admin/assets/js/main.js"></script>

    <script src="{{ asset('admin/assets/js/ui-toasts.js') }}"></script>

    <!-- Page JS -->
    <script src="/admin/assets/js/dashboards-analytics.js"></script>

    <!-- Select2 -->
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

        $('.copyBtn').click(function() {
            var btn = $(this);
            var btnHtml = btn.html();
            btn.html('Copied');
            var copyText = btn.data('copytext');
            navigator.clipboard.writeText(copyText);
            setTimeout(() => {
                btn.html(btnHtml);
            }, 1500);
        });

        function updateDateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                //year: 'numeric'
            };
            const formattedDate = now.toLocaleDateString('en-US', options);
            const formattedTime = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('clock').innerHTML = `${formattedDate}, ${formattedTime}`;
        }
        setInterval(updateDateTime, 1000);
        updateDateTime();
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
    <script>
        $(document).ready(function() {
            $(document).on("click", ".image-preview", function() {
                $(this).closest(".form-group").find(".file-input").click();
            });
            $(document).on("change", ".file-input", function(event) {
                let input = $(this);
                let file = event.target.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        let previewDiv = input.closest(".form-group").find(".image-preview");
                        previewDiv.html(`<img src="${e.target.result}" class="img-fluid" style="max-width: 100%; max-height: 100%;">`);
                        input.closest(".form-group").find(".remove-image").removeClass("d-none");
                    };
                    reader.readAsDataURL(file);
                }
            });
            $(document).on("click", ".remove-image", function() {
                let formGroup = $(this).closest(".form-group");
                formGroup.find(".image-preview").html(`<span class="text-muted">Click to Upload</span>`);
                formGroup.find(".file-input").val("");
                $(this).addClass("d-none");
            });
        });
    </script>

    <!-- Flatpickr CSS-->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Dropzone.js JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    @stack('scripts')
</body>

</html>