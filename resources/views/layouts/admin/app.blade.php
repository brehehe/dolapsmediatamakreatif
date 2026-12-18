@auth
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>AdminLTE 3 | Dashboard</title>

        <!-- Google Font: Source Sans Pro -->
        <link rel="stylesheet"
            href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{ asset('assets/admin') }}/plugins/fontawesome-free/css/all.min.css">
        <!-- Ionicons -->
        <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
        <!-- Tempusdominus Bootstrap 4 -->
        <link rel="stylesheet"
            href="{{ asset('assets/admin') }}/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        <!-- iCheck -->
        <link rel="stylesheet" href="{{ asset('assets/admin') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
        <!-- JQVMap -->
        <link rel="stylesheet" href="{{ asset('assets/admin') }}/plugins/jqvmap/jqvmap.min.css">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{ asset('assets/admin') }}/dist/css/adminlte.min.css">
        <!-- overlayScrollbars -->
        <link rel="stylesheet" href="{{ asset('assets/admin') }}/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
        <!-- Daterange picker -->
        <link rel="stylesheet" href="{{ asset('assets/admin') }}/plugins/daterangepicker/daterangepicker.css">
        <!-- summernote -->
        <link rel="stylesheet" href="{{ asset('assets/admin') }}/plugins/summernote/summernote-bs4.min.css">
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @livewireStyles
        @yield('style')
    </head>

    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper">
        @else
            <!DOCTYPE html>
            <html lang="en">

            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>AdminLTE 3 | Log in</title>

                <!-- Google Font: Source Sans Pro -->
                <link rel="stylesheet"
                    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
                <!-- Font Awesome -->
                <link rel="stylesheet" href="{{ asset('assets/admin') }}/plugins/fontawesome-free/css/all.min.css">
                <!-- icheck bootstrap -->
                <link rel="stylesheet"
                    href="{{ asset('assets/admin') }}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
                <!-- Theme style -->
                <link rel="stylesheet" href="{{ asset('assets/admin') }}/dist/css/adminlte.min.css">
                <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
                @livewireStyles
                @yield('style')
            </head>

            <body class="hold-transition login-page">
            @endauth

            @auth
                @livewire('admin.components.header')
                @livewire('admin.components.navbar')

                <div class="content-wrapper">
                    @yield('content')
                </div>
                @livewire('admin.components.footer')
            @else
                @yield('content')
            @endauth

            @auth
        </div>
        <!-- ./wrapper -->

        <!-- jQuery -->
        <script src="{{ asset('assets/admin') }}/plugins/jquery/jquery.min.js"></script>
        <!-- jQuery UI 1.11.4 -->
        <script src="{{ asset('assets/admin') }}/plugins/jquery-ui/jquery-ui.min.js"></script>
        <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
        <script>
            $.widget.bridge('uibutton', $.ui.button)
        </script>
        <!-- Bootstrap 4 -->
        <script src="{{ asset('assets/admin') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- ChartJS -->
        <script src="{{ asset('assets/admin') }}/plugins/chart.js/Chart.min.js"></script>
        <!-- Sparkline -->
        <script src="{{ asset('assets/admin') }}/plugins/sparklines/sparkline.js"></script>
        <!-- JQVMap -->
        <script src="{{ asset('assets/admin') }}/plugins/jqvmap/jquery.vmap.min.js"></script>
        <script src="{{ asset('assets/admin') }}/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
        <!-- jQuery Knob Chart -->
        <script src="{{ asset('assets/admin') }}/plugins/jquery-knob/jquery.knob.min.js"></script>
        <!-- daterangepicker -->
        <script src="{{ asset('assets/admin') }}/plugins/moment/moment.min.js"></script>
        <script src="{{ asset('assets/admin') }}/plugins/daterangepicker/daterangepicker.js"></script>
        <!-- Tempusdominus Bootstrap 4 -->
        <script src="{{ asset('assets/admin') }}/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js">
        </script>
        <!-- Summernote -->
        <script src="{{ asset('assets/admin') }}/plugins/summernote/summernote-bs4.min.js"></script>
        <!-- overlayScrollbars -->
        <script src="{{ asset('assets/admin') }}/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
        <!-- AdminLTE App -->
        <script src="{{ asset('assets/admin') }}/dist/js/adminlte.js"></script>
        <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
        <script src="{{ asset('assets/admin') }}/dist/js/pages/dashboard.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
        @livewireScripts
        @yield('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
        <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .then(editor => {
                document.querySelector('#submit').addEventListener('click', () => {
                    let note = $('#editor').data('note');
                    eval(note).set('deskripsi', editor.getData());
                });
            })
            .catch(error => {
                console.error(error);
            });

        </script>
        <script>
            function showPassword() {
                var x = document.getElementById("password");
                var i = document.getElementById("changeicon");

                if (x.type === "password") {
                    i.setAttribute("class", "fa fa-eye");
                    x.type = "text";
                } else {
                    i.setAttribute("class", "fa fa-eye-slash");
                    x.type = "password";
                }
            }

            function showPasswordConfirmation() {
                var x = document.getElementById("password_confirmation");
                var i = document.getElementById("changeicon_confirmation");

                if (x.type === "password") {
                    i.setAttribute("class", "fa fa-eye");
                    x.type = "text";
                } else {
                    i.setAttribute("class", "fa fa-eye-slash");
                    x.type = "password";
                }
            }

            const Toast = Swal.mixin({
                toast: true,
                position: 'bottom-right',
                showConfirmButton: false,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            window.addEventListener('alert', ({
                detail: {
                    type,
                    message,
                    timer
                }
            }) => {
                Toast.fire({
                    icon: type,
                    title: message,
                    timer: timer
                })
            });
        </script>
    </body>

    </html>
@else
    <!-- jQuery -->
    <script src="{{ asset('assets/admin') }}/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('assets/admin') }}/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('assets/admin') }}/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    @livewireScripts
    @yield('scripts')

    <script>
        function showPassword() {
            var x = document.getElementById("password");
            var i = document.getElementById("changeicon");

            if (x.type === "password") {
                i.setAttribute("class", "fa fa-eye");
                x.type = "text";
            } else {
                i.setAttribute("class", "fa fa-eye-slash");
                x.type = "password";
            }
        }

        function showPasswordConfirmation() {
            var x = document.getElementById("password_confirmation");
            var i = document.getElementById("changeicon_confirmation");

            if (x.type === "password") {
                i.setAttribute("class", "fa fa-eye");
                x.type = "text";
            } else {
                i.setAttribute("class", "fa fa-eye-slash");
                x.type = "password";
            }
        }

        const Toast = Swal.mixin({
            toast: true,
            position: 'bottom-right',
            showConfirmButton: false,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        window.addEventListener('alert', ({
            detail: {
                type,
                message,
                timer
            }
        }) => {
            Toast.fire({
                icon: type,
                title: message,
                timer: timer
            })
        });
    </script>
    </body>

    </html>

@endauth
