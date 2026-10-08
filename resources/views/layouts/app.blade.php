<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SENNOVA - Aplica">
    <meta name="author" content="Centro de Automatización Industrial">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>SENNOVA - Aplica</title>

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon.png') }}">
    <!-- Bootstrap Core CSS -->
    <link href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Calendar CSS -->
    <link href="{{ asset('assets/plugins/calendar/dist/fullcalendar.css') }}" rel="stylesheet" />
    <!-- Custom CSS for alerts -->
    <link href="{{ asset('assets/plugins/sweetalert/sweetalert.css') }}" rel="stylesheet" type="text/css">
    <!-- Style for the carrusel -->
    <link href="{{ asset('assets/plugins/prism/prism.css') }}" rel="stylesheet">
    <!-- toast CSS -->
    <link href="{{ asset('assets/plugins/toast-master/css/jquery.toast.css') }}" rel="stylesheet">
    <!-- chartist CSS -->
    <link href="{{ asset('assets/plugins/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}"
        rel="stylesheet">
    <link href="{{ asset('assets/plugins/dropify/dist/css/dropify.min.css') }}" rel="stylesheet">
    <!-- Popup CSS -->
    <link href="{{ asset('assets/plugins/Magnific-Popup-master/dist/magnific-popup.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('resources/css/style.css') }}" rel="stylesheet">
     <!-- cards CSS -->
    <link href="{{ asset('resources/css/pages/user-card.css') }}" rel="stylesheet">
    <!-- You can change the theme colors from here -->
    <link href="{{ asset('resources/css/colors/default-dark.css') }}" id="theme" rel="stylesheet">
    <!-- Style for the selects -->
    <link href="{{ asset('resources/lib/select2/css/select2.css') }}" rel="stylesheet">
    <!-- Dashboard 1 Page CSS -->
    <link href="{{ asset('resources/css/pages/dashboard4.css') }}" rel="stylesheet">
    <link href="{{ asset('resources/css/pages/dashboard1.css') }}" rel="stylesheet">
    <!-- Custom styles del proyecto -->
    <link href="{{ asset('resources/css/custom.css') }}" rel="stylesheet">

    <!-- Page plugins css -->
    <link href="{{ asset('assets/plugins/clockpicker/dist/jquery-clockpicker.min.css') }}" rel="stylesheet">
    <!-- Color picker plugins css -->
    <link href="{{ asset('assets/plugins/jquery-asColorPicker-master/css/asColorPicker.css') }}" rel="stylesheet">
    <!-- Date picker plugins css -->
    <link href="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Daterange picker plugins css -->
    <link href="{{ asset('assets/plugins/timepicker/bootstrap-timepicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet">

    <!-- Scripts -->
    <script src="{{ asset('resources/lib/jQuery/jQuery-2.1.4.min.js') }}"></script>
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

</head>

<body class="fix-header card-no-border fix-sidebar">
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">SENNOVA - Aplica</p>
        </div>
    </div>


    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-light">
                <!-- ============================================================== -->
                <!-- Logo -->
                <!-- ============================================================== -->
                <div class="navbar-header">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <!-- Logo icon --><b>
                            <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                            <!-- Dark Logo icon -->
                            <img src="{{ asset('assets/images/logo-icon.png') }}" alt="homepage" class="dark-logo" />
                            <!-- Light Logo icon -->
                            <img src="{{ asset('assets/images/logo-light-icon.png') }}" alt="homepage"
                                class="light-logo" />
                        </b>
                        <!--End Logo icon -->
                        <!-- Logo text --><span>
                            <!-- dark Logo text -->
                            <img src="{{ asset('assets/images/logo-text-home.png') }}" alt="homepage"
                                class="dark-logo" />
                            <!-- Light Logo text -->
                            <img src="{{ asset('assets/images/logo-text-home.png') }}" class="light-logo"
                                alt="homepage" />
                        </span>
                    </a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav mr-auto">
                        <!-- This is  -->
                        <li class="nav-item"> <a class="nav-link nav-toggler hidden-md-up waves-effect waves-dark"
                                href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                        <li class="nav-item"> <a class="nav-link sidebartoggler hidden-sm-down waves-effect waves-dark"
                                href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                        <li class="nav-item hidden-sm-down"></li>
                    </ul>
                    <button class="btn btn-secondary waves-effect waves-light" type="button"><span class="btn-label"><i
                                class="fa fa-user"></i></span>{{ Auth::user()->name }}</button>

                    <!-- ============================================================== -->
                    <!-- User profile and search -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav my-lg-0">
                        <!-- ============================================================== -->
                        <!-- Language -->
                        <!-- ============================================================== -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark" href=""
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i
                                    class="flag-icon flag-icon-co"></i></a>

                        </li>

                </div>
            </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div class="scroll-sidebar">
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li class="user-profile">
                            <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false">
                                @if (isset(Auth::user()->foto))
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="user" />
                                @else
                                    <img src="{{ asset('assets/images/users/download.png') }}" alt="user" />
                                @endif
                                <span class="hide-menu">
                                @if (Auth::user()->name != 'Admin')
                                    {{ Auth::user()->name }}
                                @else
                                    {{ 'Administrador' }}
                                @endif
                                </span>
                            </a>


                            <ul aria-expanded="false" class="collapse">
                                <li><a href="{{ route('users.profile') }}">Mi Perfil </a></li>
                                <li><a href="{{ route('user.show', ['user' => Auth::user()]) }}">Mi Cuenta</a></li>
                                <li><a href="{{ route('users.status') }}">Mis Estados</a></li>
                                <li><a href="{{ route('users.viewer', ['user' => Auth::user()]) }}">Observador</a>
                                </li>
                                <li><a href="{{ route('deserciones.index') }}">Ruta de Deserción</a></li>
                                <li><a href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"></i>Salir</a>
                                </li>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    class="d-none">
                                    @csrf
                                </form>
                            </ul>
                        </li>
                        <li class="nav-devider"></li>
                        <li class="nav-small-cap">MODULOS DEL SISTEMA</li>
                        <li><a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false">
                                <i class="mdi mdi-account"></i><span class="hide-menu">Gestión de Usuarios</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a class="nav-link"
                                        href="{{ route('users.index1') }}">{{ __('Cuentas de Acceso') }}</a>
                                </li>
                                <li><a class="nav-link"
                                        href="{{ route('usuarios.index') }}">{{ __('Usuarios') }}</a>
                                </li>
                                <li><a class="nav-link"
                                        href="{{ route('roles.index') }}">{{ __('Pefiles y Roles') }}</a>
                                </li>
                                <li><a class="nav-link"
                                        href="{{ route('permisos.index') }}">{{ __('Permisos') }}</a>
                                </li>
                           
                            </ul>
                        </li>
                        <li><a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i
                                    class="mdi mdi-checkbox-marked-outline"></i><span
                                    class="hide-menu">Asistencia</span></a>
                            <ul aria-expanded="false" class="collapse">

                                <li><a href="{{ route('areas.index') }}">{{ __('Areas') }}</a></li>

                                <li><a href="{{ route('programas.index') }}">{{ __('Programas') }}</a></li>

                                <li><a href="{{ route('fichaacademicas.index') }}">{{ __('Fichas Academicas') }}</a>
                                </li>

                                <li><a href="{{ route('grupos.index') }}">{{ __('Grupos') }}</a></li>

                                <li><a href="{{ route('asistencias.index') }}">{{ __('Asistencias') }}</a></li>

                                <li><a href="{{ route('novedades.index') }}">Novedades</a></li>

                                <li><a href="{{ route('tiponovedades.index') }}">Tipo Novedad</a></li>

                                <li><a href="{{ route('documentos.index') }}">Documentos</a></li>

                            </ul>
                        </li>
                        <li><a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i
                                    class="mdi mdi-sitemap"></i><span class="hide-menu">Comité Organizador</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="{{ route('motivocitaciones.index') }}">{{ __('Solicitud') }}</a></li>
                                <li><a href="{{ route('agendas.index') }}">{{ __('Agenda') }}</a></li>
                                <li><a href="{{ route('comites.index') }}">{{ __('Comite') }}</a></li>
                                <li><a class="nav-link" href="{{ route('planmejoramientos.index') }}">Plan de Mejoramiento</a></li>
                            </ul>
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i
                                    class="mdi mdi-book-open-page-variant"></i><span class="hide-menu">Seguimiento
                                    Prac.</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="{{ route('practicas.index') }}">{{ __('Practicas') }} y Gestores</a>
                                </li>
                                <li><a href="{{ route('visitas.index') }}">{{ __('Visitas') }}</a></li>
                                <li><a href="{{ route('documentos.index') }}">{{ __('Documentos') }}</a></li>
                            </ul>
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i
                                    class="mdi mdi-theater"></i><span class="hide-menu">Ambientes</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="{{ route('ambientes.index') }}">{{ __('Ambientes') }}</a></li>
                                <li><a href="{{ route('categorias.index') }}">{{ __('Categorias') }}</a></li>
                                <li><a href="{{ route('inventarios.index') }}">{{ __('Inventarios') }}</a></li>
                                <li><a href="{{ route('asignacion_ambientes.index') }}">{{ __('Asignaciones') }}</a>
                                </li>
                                <li><a
                                        href="{{ route('detalle_asignacion_ambientes.index') }}">{{ __('Novedades') }}</a>
                                </li>
                                <li><a href="{{ route('tipo_nov_ambientes.index') }}">{{ __('Tipo de Novedad') }}</a>
                                </li>
                            </ul>
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i
                                    class="mdi mdi-weather-night"></i><span class="hide-menu">Horas
                                    Nocturnas</span></a>
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i
                                    class="mdi mdi-chart-bar"></i><span class="hide-menu">Analitica</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a class="nav-link" href="{{ route('users.analytical') }}">{{ __('Consultas') }}</a></li>
                            </ul>
                        </li>
                        <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i
                                    class="mdi mdi-help-circle"></i><span class="hide-menu">Ayudas</span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a class="nav-link" href="{{ route('documentos.visorpdf', 'SGPS_Usuario.pdf') }}">{{ __('Manual de Usuario') }}</a></li>

                                <li><a class="nav-link" href="#">{{ __('Manual Técnico') }}</a>
                                    <ul aria-expanded="false" class="collapse">
                                        <li><a class="nav-link"
                                                href="{{ route('documentos.visorpdf', 'SGPS_Definicion.pdf') }}">{{ __('Definiciones UML') }}</a>
                                        </li>
                                        <li><a class="nav-link"
                                                href="{{ route('documentos.visorpdf', 'SGPS_Analisis.pdf') }}">{{ __('Análisis') }}</a>
                                        </li>
                                        <li><a class="nav-link"
                                                href="{{ route('documentos.visorpdf', 'SGPS_Disenio.pdf') }}">{{ __('Diseño') }}</a>
                                        </li>
                                    </ul>
                                </li>
                                <li><a class="nav-link" href="{{ route('users.about') }}">{{ __('Acerca de') }}</a></li>
                            <ul>
                        </li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">

            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">
                <!-- ============================================================== -->
                <!-- Bread crumb and right sidebar toggle -->
                <!-- ============================================================== -->

                <!-- ============================================================== -->
                <!-- Start Page Content -->
                <!-- ============================================================== -->
                <main class="py-4">
                    @yield('content')
                </main>
                <!-- ============================================================== -->
                <!-- End PAge Content -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Right sidebar -->
                <!-- ============================================================== -->

                <!-- ============================================================== -->
                <!-- footer -->
                <!-- ============================================================== -->
                <footer class="footer">
                    <div class="float-right mr-2">
                        <img src="{{ asset('assets/images/logo-footer.png') }}" class="dark-logo" />
                    </div>
                    <strong><br>
                        <span style="font-size: 15px;">© 2023 Aplica by
                            Centro de Automatización Industrial Sena Regional Caldas</span></strong>
                </footer>
                <!-- ============================================================== -->
                <!-- End footer -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Page wrapper  -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Wrapper -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- All Jquery -->
        <!-- ============================================================== -->

        <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
        <!-- Bootstrap tether Core JavaScript -->
        <script src="{{ asset('assets/plugins/bootstrap/js/popper.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
        <!-- slimscrollbar scrollbar JavaScript -->
        <script src="{{ asset('resources/js/perfect-scrollbar.jquery.min.js') }}"></script>
        <!--Wave Effects -->
        <script src="{{ asset('resources/js/waves.js') }}"></script>
        <!--Menu sidebar -->
        <script src="{{ asset('resources/js/sidebarmenu.js') }}"></script>
        <!--stickey kit -->
        <script src="{{ asset('assets/plugins/sticky-kit-master/dist/sticky-kit.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/sparkline/jquery.sparkline.min.js') }}"></script>
        <!--Custom JavaScript -->
        <script src="{{ asset('resources/js/custom.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/prism/prism.js') }}"></script>
        <!-- Magnific popup JavaScript -->
        <!-- Popup CSS -->
        <script src="{{ asset('assets/plugins/Magnific-Popup-master/dist/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/Magnific-Popup-master/dist/jquery.magnific-popup-init.js') }}"></script>
        <!-- Sweet-Alert  -->
        <script src="{{ asset('assets/plugins/sweetalert/sweetalert.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/sweetalert/jquery.sweet-alert.custom.js') }}"></script>
        <!--c3 JavaScript -->
        <script src="{{ asset('assets/plugins/d3/d3.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/c3-master/c3.min.js') }}"></script>
        <!-- Toast-Alert  -->
        <script src="{{ asset('assets/plugins/toast-master/js/jquery.toast.js') }}"></script>
        <script src="{{ asset('resources/js/toastr.js') }}"></script>

        @if(session('success'))
        <script>
            $.toast({
                heading: 'Éxito',
                text: {!! json_encode(session('success')) !!},
                position: 'top-right',
                loaderBg: '#2fbe4e',
                icon: 'success',
                hideAfter: 3500,
                stack: 6
            });
        </script>
        @endif
        @if(session('error'))
        <script>
            $.toast({
                heading: 'Error',
                text: {!! json_encode(session('error')) !!},
                position: 'top-right',
                loaderBg: '#ff6849',
                icon: 'error',
                hideAfter: 8000,
                stack: 6
            });
        </script>
        @endif
        @if(session('info'))
        <script>
            $.toast({
                heading: 'Aviso',
                text: {!! json_encode(session('info')) !!},
                position: 'top-right',
                loaderBg: '#398bf7',
                icon: 'info',
                hideAfter: 5000,
                stack: 6
            });
        </script>
        @endif

        <script>
            (function () {
                var flash = sessionStorage.getItem('flashToast');
                if (flash) {
                    sessionStorage.removeItem('flashToast');
                    try {
                        var data = JSON.parse(flash);
                        $.toast({
                            heading: data.type === 'success' ? 'Éxito' : 'Error',
                            text: data.message,
                            position: 'top-right',
                            loaderBg: data.type === 'success' ? '#2fbe4e' : '#ff6849',
                            icon: data.type === 'success' ? 'success' : 'error',
                            hideAfter: data.type === 'success' ? 3500 : 8000,
                            stack: 6
                        });
                    } catch (e) {}
                }
            })();
        </script>

        {{-- LÍNEA PARA VALIDAR LA HORA --}}
        <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.3/jquery.validate.min.js"></script>


        <!-- ============================================================== -->
        <!-- This page plugins -->
        <!-- ============================================================== -->
        <!--sparkline JavaScript -->
        <script src="{{ asset('assets/plugins/sparkline/jquery.sparkline.min.js') }}"></script>
        <!--morris JavaScript -->
        <script src="{{ asset('assets/plugins/chartist-js/dist/chartist.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js') }}">
        </script>
        <!-- Chart JS -->
        <script src="{{ asset('resources/js/dashboard4.js') }}"></script>
        <!-- ============================================================== -->
        <!-- Style switcher -->
        <!-- ============================================================== -->
        <script src="{{ asset('assets/plugins/styleswitcher/jQuery.style.switcher.js') }}"></script>
        <script src="{{ asset('resources/lib/select2/js/select2.js') }}"></script>
        <script src="{{ asset('resources/js/instascan.min.js') }}"></script>
        <script src="{{ asset('resources/js/function.js') }}?v={{ @filemtime(public_path('resources/js/function.js')) }}"></script>
        <!-- <script src="{{ asset('resources/js/jquery-3.3.1.js') }}"></script> -->
        <!-- This is data table -->
        <script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <!-- start - This is for export functionality only -->
        <script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.flash.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
        <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
        <script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
        <!-- Calendar JavaScript -->
        <script src="{{ asset('assets/plugins/calendar/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/moment/moment.js') }}"></script>
        <script src="{{ asset('assets/plugins/calendar/dist/fullcalendar.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/calendar/dist/cal-init.js') }}"></script>
        <script src="{{ asset('assets/plugins/calendar/dist/function.js') }}"></script>

        {{-- <script src="https://select2.org/getting-started/installation"></script> --}}
        <!-- end - This is for export functionality only -->
        <script>
            $(document).ready(function() {
                absolute_route = "{{ url('/') }}";
                
                // Para myTable - agregamos orden descendente por la primera columna
                $('#myTable').DataTable({
                    "order": [[0, 'desc']]
                });
                
                // Para example - ya tiene configuración de orden descendente
                var table = $('#example').DataTable({
                    "columnDefs": [{
                        "visible": false,
                        "targets": 2
                    }],
                    "order": [[0, 'desc']],  // Orden descendente por columna 0
                    "displayLength": 50,
                    "drawCallback": function(settings) {
                        var api = this.api();
                        var rows = api.rows({
                            page: 'current'
                        }).nodes();
                        var last = null;
                        api.column(2, {
                            page: 'current'
                        }).data().each(function(group, i) {
                            if (last !== group) {
                                $(rows).eq(i).before(
                                    '<tr class="group"><td colspan="5">' + group +
                                    '</td></tr>');
                                last = group;
                            }
                        });
                    }
                });
                
                // Order by the grouping
                $('#example tbody').on('click', 'tr.group', function() {
                    var currentOrder = table.order()[0];
                    if (currentOrder[0] === 2 && currentOrder[1] === 'desc') {
                        table.order([0, 'asc']).draw();
                    } else {
                        table.order([0, 'desc']).draw();
                    }
                });

                // Para example23 - ya tiene configuración de orden descendente
                $('#example23').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ],
                    "order": [[0, 'desc']],  // Orden descendente por columna 0
                    pageLength: 20
                });
            });
        </script>
        <!-- ============================================================== -->
        <!-- Style switcher -->
        <!-- ============================================================== -->
        <script src="{{ asset('assets/plugins/styleswitcher/jQuery.style.switcher.js') }}"></script>

        {{-- este es el scrip para la url --}}
        <script src="{{ asset('assets/plugins/dropify/dist/js/dropify.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                // Basic
                $('.dropify').dropify();

                // Translated
                $('.dropify-fr').dropify({
                    messages: {
                        default: 'Glissez-déposez un fichier ici ou cliquez',
                        replace: 'Glissez-déposez un fichier ou cliquez pour remplacer',
                        remove: 'Supprimer',
                        error: 'Désolé, le fichier trop volumineux'
                    }
                });

                // Resto del código de configuración e inicialización de eventos
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Encuentra el label dentro del div con id "example23_filter"
                var label = document.querySelector('#example23_filter label');

                if (label) {
                    // Almacena el campo de búsqueda original
                    var searchInput = label.querySelector('input[type="search"]');

                    // Reemplaza solo el texto actual "Search" por "Buscar" en el label
                    label.textContent = "Buscar: ";

                    // Vuelve a agregar el campo de búsqueda al label
                    label.appendChild(searchInput);
                }
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Encuentra el div con id "example23_info"
                var infoDiv = document.querySelector('#example23_info');

                if (infoDiv) {
                    // Obtiene el texto actual en el div
                    var infoText = infoDiv.textContent;

                    // Divide el texto en partes para obtener la información necesaria
                    var parts = infoText.split(' ');
                    // var entriesText = parts[5]; // "entries"

                    // Traducción personalizada de "Showing" a "Mostrando"
                    var translatedText = "Mostrando " + parts[1] + " al " + parts[3] + " de " + parts[5] + " entradas ";

        <!-- ============================================================== -->
        <!-- Modal Global Visor de Documentos (PDFs, Imágenes) -->
        <!-- ============================================================== -->
        <div class="modal fade" id="modalVisorDocumento" tabindex="-1" role="dialog" aria-labelledby="modalVisorDocumentoLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document" style="max-width: 90vw; margin: 1.75rem auto;">
                <div class="modal-content shadow-lg" style="border-radius: 12px; overflow: hidden; border: none;">
                    <div class="modal-header bg-success text-white py-3">
                        <h5 class="modal-title font-weight-bold d-flex align-items-center" id="modalVisorDocumentoLabel" style="color: #fff;">
                            <i class="fa fa-file-text-o mr-2" style="font-size: 1.2rem;"></i> <span id="visorDocTitulo">Visualizador de Documento</span>
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9; font-size: 1.5rem;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-0" style="background-color: #2b2b2b; min-height: 75vh; position: relative;">
                        <div id="visorDocLoading" class="text-center py-5" style="color: #fff;">
                            <div class="spinner-border text-success" role="status" style="width: 3rem; height: 3rem;">
                                <span class="sr-only">Cargando...</span>
                            </div>
                            <p class="mt-3 font-weight-bold" style="color: #ccc;">Cargando documento...</p>
                        </div>
                        <div id="visorDocContenedor" style="width: 100%; height: 75vh; display: none;"></div>
                    </div>
                    <div class="modal-footer bg-light py-2 justify-content-between">
                        <div>
                            <span id="visorDocInfo" class="badge badge-success text-white font-weight-bold px-2 py-1"></span>
                        </div>
                        <div>
                            <a id="visorDocDescargar" href="#" download class="btn btn-outline-success btn-sm">
                                <i class="fa fa-download"></i> Descargar
                            </a>
                            <a id="visorDocNuevaPestana" href="#" target="_blank" class="btn btn-outline-primary btn-sm ml-1">
                                <i class="fa fa-external-link"></i> Abrir en pestaña nueva
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm ml-1" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function verDocumentoModal(url, titulo, extension) {
                if (!url || url.trim() === '') {
                    if (typeof swal === 'function') {
                        swal('Aviso', 'No se ha proporcionado una ruta válida para el documento.', 'warning');
                    } else {
                        alert('No se ha proporcionado una ruta válida para el documento.');
                    }
                    return;
                }

                $('#visorDocTitulo').text(titulo || 'Visualizador de Documento');
                $('#visorDocDescargar').attr('href', url);
                $('#visorDocNuevaPestana').attr('href', url);
                $('#visorDocLoading').show();
                $('#visorDocContenedor').hide().empty();

                if (!extension) {
                    extension = url.split('?')[0].toLowerCase().split('.').pop();
                }
                extension = String(extension).toLowerCase().replace(/^\./, '');
                $('#visorDocInfo').text('FORMATO: ' + extension.toUpperCase());

                var html = '';
                if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp'].includes(extension)) {
                    html = '<div class="d-flex justify-content-center align-items-center h-100 p-3" style="background: #1e1e1e;">' +
                           '<img src="' + url + '" class="img-fluid rounded shadow" style="max-height: 72vh; max-width: 100%; object-fit: contain;" alt="Vista previa del documento" onerror="this.parentElement.innerHTML=\'<div class=\\\'text-white text-center py-5\\\'><i class=\\\'fa fa-exclamation-triangle fa-3x text-warning mb-3\\\'></i><h5>No se pudo cargar la imagen</h5><p class=\\\'text-muted\\\'>El archivo no fue encontrado en el servidor.</p></div>\'" />' +
                           '</div>';
                } else if (extension === 'pdf') {
                    html = '<iframe src="' + url + '#toolbar=1&navpanes=0" width="100%" height="100%" style="border: none; min-height: 75vh;" frameborder="0"></iframe>';
                } else {
                    html = '<div class="text-center py-5 text-white" style="background: #2b2b2b;">' +
                           '<i class="fa fa-file-text-o fa-4x text-info mb-3"></i>' +
                           '<h5 class="text-white">Previsualización no disponible directamente para este formato (.' + extension + ')</h5>' +
                           '<p class="text-muted">Puedes descargar el archivo o abrirlo con una aplicación externa.</p>' +
                           '<a href="' + url + '" class="btn btn-success mt-2" download><i class="fa fa-download"></i> Descargar Archivo</a>' +
                           '</div>';
                }

                $('#visorDocContenedor').html(html);

                setTimeout(function() {
                    $('#visorDocLoading').hide();
                    $('#visorDocContenedor').fadeIn(200);
                }, 350);

                $('#modalVisorDocumento').modal('show');
            }
        </script>
</body>

</html>

