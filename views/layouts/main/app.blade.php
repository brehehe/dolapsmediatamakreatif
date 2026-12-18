<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta name="description" content="Learnpro - Education University School Kindergarten Learning HTML Template" />
    <meta name="keywords" content="education,school,university,educational,learn,learning,teaching,workshop" />
    <meta name="author" content="ThemeMascot" />
    <title>93DC - Dolaps Community</title>
    <link href="{{ asset('assets/main') }}/images/favicon.png" rel="shortcut icon" type="image/png">
    <link href="{{ asset('assets/main') }}/images/apple-touch-icon.png" rel="apple-touch-icon">
    <link href="{{ asset('assets/main') }}/images/apple-touch-icon-72x72.png" rel="apple-touch-icon" sizes="72x72">
    <link href="{{ asset('assets/main') }}/images/apple-touch-icon-114x114.png" rel="apple-touch-icon"
        sizes="114x114">
    <link href="{{ asset('assets/main') }}/images/apple-touch-icon-144x144.png" rel="apple-touch-icon"
        sizes="144x144">
    <link href="{{ asset('assets/main') }}/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/main') }}/css/jquery-ui.min.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/main') }}/css/animate.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/main') }}/css/css-plugin-collections.css" rel="stylesheet" />
    <link href="{{ asset('assets/main') }}/css/menuzord-megamenu.css" rel="stylesheet" />
    <link id="menuzord-menu-skins" href="{{ asset('assets/main') }}/css/menuzord-skins/menuzord-rounded-boxed.css"
        rel="stylesheet" />
    <link href="{{ asset('assets/main') }}/css/style-main.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/main') }}/css/custom-bootstrap-margin-padding.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/main') }}/css/responsive.css" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/main') }}/js/revolution-slider/css/settings.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/main') }}/js/revolution-slider/css/layers.css" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/main') }}/js/revolution-slider/css/navigation.css" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/main') }}/css/colors/theme-skin-color-set1.css" rel="stylesheet" type="text/css">
    <script src="{{ asset('assets/main') }}/js/jquery-2.2.4.min.js"></script>
    <script src="{{ asset('assets/main') }}/js/jquery-ui.min.js"></script>
    <script src="{{ asset('assets/main') }}/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets/main') }}/js/jquery-plugin-collection.js"></script>
    <script src="{{ asset('assets/main') }}/js/revolution-slider/js/jquery.themepunch.tools.min.js"></script>
    <script src="{{ asset('assets/main') }}/js/revolution-slider/js/jquery.themepunch.revolution.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
    @yield('style')
</head>

<body class="">
    <div id="wrapper" class="clearfix">
        @livewire('main.components.header')
        <div class="main-content">
            @yield('content')
        </div>
        @livewire('main.components.footer')
        <a class="scrollToTop" href="#"><i class="fa fa-angle-up"></i></a>
    </div>
    @livewireScripts
    @yield('scripts')
    <script src="{{ asset('assets/main') }}/js/custom.js"></script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.actions.min.js"></script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.carousel.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.kenburn.min.js"></script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.layeranimation.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.migration.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.navigation.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.parallax.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.slideanims.min.js">
    </script>
    <script type="text/javascript"
        src="{{ asset('assets/main') }}/js/revolution-slider/js/extensions/revolution.extension.video.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <script src="https://cdn.ckeditor.com/ckeditor5/30.0.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .then(editor => {
                document.querySelector('#submit').addEventListener('click', () => {
                    let note = $('#editor').data('note');
                    eval(note).set('portfolio', editor.getData());
                });
            })
            .catch(error => {
                console.error(error);
            });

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
