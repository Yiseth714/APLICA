<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon.png') }}">
    <title>@yield('titulo', 'SENNOVA - Aplica Pro')</title>
    <link href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('resources/css/pages/login-register-lock.css') }}" rel="stylesheet">
    <link href="{{ asset('resources/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('resources/css/colors/default-dark.css') }}" id="theme" rel="stylesheet">
</head>

<body>
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">Aplica Pro</p>
        </div>
    </div>

    <section id="wrapper" class="login-register login-sidebar"
        style="background-image:url({{ asset('assets/images/background/login-register.jpg') }});">
        <div class="login-box card">
            <div class="card-body">
                <a href="{{ route('login') }}" class="text-center db"><img
                        src="{{ asset('assets/images/logo-icon.png') }}" alt="Home" /><br /><img
                        src="{{ asset('assets/images/logo-text-home.png') }}" alt="Home" /></a>

                @yield('content')

                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 m-t-10 text-center">
                        <img src="{{ asset('assets/images/logo-login.png') }}" class="dark-logo" />
                    </div>
                    <br><br><br><br><br><br>
                    <div class="col-xs-12 col-sm-12 col-md-12 m-t-10 text-center">
                        © 2023 Aplica Pro by Centro de Automatización Industrial SENNOVA - Regional Caldas
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $(".preloader").fadeOut();
        });
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        });
    </script>
</body>

</html>
