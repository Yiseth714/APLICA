@extends('layouts.app')

@php
    $filtro = 'Cuentas';
@endphp

@php
    $status_at = 'Cuentas';
@endphp

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Gestión de Usuarios</strong></li>
                <li class="breadcrumb-item active"><strong>Mi Perfil</strong></li>
            </ol>
        </div>
    </div>

    @includeif('partials.errors')
    <!-- ============================================================== -->
    <!-- Start Page Content -->
    <!-- ============================================================== -->
    <!-- Row -->
    <div class="row">
        <!-- Column -->
        <div class="col-lg-4 col-xlg-3 col-md-5">
            <div class="card">
                <div class="card-body">
                    <center class="m-t-30">
                        @if (isset(Auth::user()->foto))
                            <img src="{{ asset('storage/' . Auth::user()->foto) }}" class="img-circle" width="150" />
                        @else
                            <img src="{{ asset('assets/images/users/download.png') }}" class="img-circle" width="150" />
                        @endif
                        <h4 class="card-title m-t-10">{{ Auth::user()->name }}</h4>
                        <h6>{{ Auth::user()->usuario->role->nombre }}</h6>
                        <div class="row text-center justify-content-md-center">
                            <div class="col-4"><a href="javascript:void(0)" class="link"><i class="icon-people"></i>
                                    <font class="font-medium">0</font>
                                </a></div>
                            <div class="col-4"><a href="javascript:void(0)" class="link"><i class="icon-picture"></i>
                                    <font class="font-medium">0</font>
                                </a></div>
                        </div>
                    </center>
                </div>
                <div>
                    <hr>
                </div>
                <div class="card-body"> <small class="text-muted">Correo Electrónico</small>
                    <h6>{{ Auth::user()->email }}</h6> <small class="text-muted p-t-30 db">Contacto</small>
                    <h6>{{ Auth::user()->usuario->telefono ?? 'No telefono available' }}</h6> <small
                        class="text-muted p-t-30 db">Dirección Sede</small>
                    <h6>Kilómetro 10 vía al Magdalena, Manizales</h6>
                    <div class="map-box">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31794.50433552481!2d-75.48436482006134!3d5.052910448701608!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e4765c431aa372b%3A0x654b7dd7a0d41ff0!2sSENA_Centro%20de%20Automatizaci%C3%B3n%20Industrial!5e0!3m2!1ses!2sco!4v1691388671248!5m2!1ses!2sco"
                            width="100%" height="150" frameborder="0" style="border:0" allowfullscreen></iframe>
                    </div> <small class="text-muted p-t-30 db">Redes Sociales</small>
                    <br />
                    <button class="btn btn-circle btn-secondary"><i class="fa fa-facebook"></i></button>
                    <button class="btn btn-circle btn-secondary"><i class="fa fa-twitter"></i></button>
                    <button class="btn btn-circle btn-secondary"><i class="fa fa-youtube"></i></button>
                </div>
            </div>
        </div>
        <!-- Column -->
        <!-- Column -->
        <div class="col-lg-8 col-xlg-9 col-md-7">
            <div class="card">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs profile-tab" role="tablist">
                    <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#home"
                            role="tab">Formaciones</a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#profile" role="tab">Prácticas</a>
                    </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#settings"
                            role="tab">Reconocimientos</a> </li>
                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#edit"
                            role="tab">Editar</a> </li>
                </ul>
                <!-- Tab panes -->
                <div class="tab-content">
                    <div class="tab-pane active" id="home" role="tabpanel">
                        <div class="card-body">
                            <div class="profiletimeline">
                                <div class="sl-item">
                                    <div class="sl-left"> <img src="{{ asset('assets/images/users/grado.png') }}"
                                            alt="user" class="img-circle" /> </div>
                                    <div class="sl-right">
                                        <div><a href="#" class="link">Analisis y Desarrollo de Software</a> <span
                                                class="sl-date">25 diciembre 2020</span>
                                            <p>Institución <a href="#"> SENA</a></p>
                                        </div>
                                    </div>
                                </div>
                                <hr>

                                <div class="sl-item">
                                    <div class="sl-left"> <img src="{{ asset('assets/images/users/grado.png') }}"
                                            alt="user" class="img-circle" /> </div>
                                    <div class="sl-right">
                                        <div><a href="#" class="link">Administración de Sistemas Informaticos</a>
                                            <span class="sl-date">15 julio 2023</span>
                                            <p>Institución <a href="#"> Universidad de Caldas</a></p>
                                            <blockquote class="m-t-10">
                                                Con participación de práctica en la Industria Licorera de Caldas
                                            </blockquote>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--second tab-->
                    <div class="tab-pane" id="profile" role="tabpanel">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 col-xs-6 b-r"> <strong>Proyecto</strong>
                                    <br>
                                    <p class="text-muted">Medidor Analitico</p>
                                </div>
                                <div class="col-md-3 col-xs-6 b-r"> <strong>Asesor(a)</strong>
                                    <br>
                                    <p class="text-muted">Dra. Sandra Milena Santamaria </p>
                                </div>
                                <div class="col-md-3 col-xs-6 b-r"> <strong>Empresa</strong>
                                    <br>
                                    <p class="text-muted">Industria Licorrera de Caldas</p>
                                </div>
                                <div class="col-md-3 col-xs-6"> <strong>Publicación</strong>
                                    <br>
                                    <p class="text-muted">Sin publicación</p>
                                </div>
                            </div>
                            <hr>
                            <p class="m-t-30">Donec pede justo, fringilla vel, aliquet nec, vulputate eget, arcu. In enim
                                justo, rhoncus ut, imperdiet a, venenatis vitae, justo. Nullam dictum felis eu pede mollis
                                pretium. Integer tincidunt.Cras dapibus. Vivamus elementum semper nisi. Aenean vulputate
                                eleifend tellus. Aenean leo ligula, porttitor eu, consequat vitae, eleifend ac, enim.</p>
                            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                                been the industry's standard dummy text ever since the 1500s, when an unknown printer took a
                                galley of type and scrambled it to make a type specimen book. It has survived not only five
                                centuries </p>
                            <p>It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum
                                passages, and more recently with desktop publishing software like Aldus PageMaker including
                                versions of Lorem Ipsum.</p>

                        </div>
                    </div>
                    <div class="tab-pane" id="settings" role="tabpanel">
                        <div class="card-body">
                            <h4 class="font-medium m-t-30">Conjunto de Habilidades</h4>
                            <hr>
                            <h5 class="m-t-30">Wordpress <span class="pull-right">80%</span></h5>
                            <div class="progress">
                                <div class="progress-bar bg-success" role="progressbar" aria-valuenow="80"
                                    aria-valuemin="0" aria-valuemax="100" style="width:80%; height:6px;"> <span
                                        class="sr-only">50% Complete</span> </div>
                            </div>
                            <h5 class="m-t-30">HTML 5 <span class="pull-right">90%</span></h5>
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="90"
                                    aria-valuemin="0" aria-valuemax="100" style="width:90%; height:6px;"> <span
                                        class="sr-only">50% Complete</span> </div>
                            </div>
                            <h5 class="m-t-30">jQuery <span class="pull-right">50%</span></h5>
                            <div class="progress">
                                <div class="progress-bar bg-danger" role="progressbar" aria-valuenow="50"
                                    aria-valuemin="0" aria-valuemax="100" style="width:50%; height:6px;"> <span
                                        class="sr-only">50% Complete</span> </div>
                            </div>
                            <h5 class="m-t-30">Photoshop <span class="pull-right">70%</span></h5>
                            <div class="progress">
                                <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="70"
                                    aria-valuemin="0" aria-valuemax="100" style="width:70%; height:6px;"> <span
                                        class="sr-only">50% Complete</span> </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="edit" role="tabpanel">
                        <form method="POST" action="" role="form" enctype="multipart/form-data">
                            @csrf
                            {{ method_field('PUT') }}
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="formacion1" placeholder="Nombre de la Formación 1">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="institucion1"  placeholder="Institución">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="fecha1"  placeholder="Fecha Finalización">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group m-b-20">
                                            <input type="textarea" class="form-control" id="notas1"  placeholder="Nota General">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="formacion2" placeholder="Nombre de la Formación 2">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="institucion2"  placeholder="Institución">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="fecha2"  placeholder="Fecha Finalización">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group m-b-20">
                                            <input type="textarea" class="form-control" id="notas2"  placeholder="Nota General">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="formacion3" placeholder="Nombre de la Formación 3">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="institucion3"  placeholder="Institución">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="fecha3"  placeholder="Fecha Finalización">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group m-b-20">
                                            <input type="textarea" class="form-control" id="notas3"  placeholder="Nota General">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="proyecto" placeholder="Nombre del Proyecto">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="asesor" placeholder="Asesor(a)">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="empresa" placeholder="Nombre Empresa">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group m-b-20">
                                            <input type="text" class="form-control" id="publicación" placeholder="Fecha de Publicación">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group m-b-20">
                                            <input type="textarea" class="form-control" id="descripcion" style="width:100%; height:100px;" placeholder="Descripción del Proyecto">
                                        </div>
                                    </div>
                                </div>
                            </div>   
                        </form> 
                    </div>  
                </div>
            </div>
        </div>
        <!-- Column -->
    </div>
    <!-- Row -->
    <!-- ============================================================== -->
    <!-- End PAge Content -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Right sidebar -->
    <!-- ============================================================== -->
    <!-- .right-sidebar -->
    <div class="right-sidebar">
        <div class="slimscrollright">
            <div class="rpanel-title"> Service Panel <span><i class="ti-close right-side-toggle"></i></span> </div>
            <div class="r-panel-body">
                <ul id="themecolors" class="m-t-20">
                    <li><b>With Light sidebar</b></li>
                    <li><a href="javascript:void(0)" data-theme="default" class="default-theme">1</a></li>
                    <li><a href="javascript:void(0)" data-theme="green" class="green-theme">2</a></li>
                    <li><a href="javascript:void(0)" data-theme="red" class="red-theme">3</a></li>
                    <li><a href="javascript:void(0)" data-theme="blue" class="blue-theme">4</a></li>
                    <li><a href="javascript:void(0)" data-theme="purple" class="purple-theme">5</a></li>
                    <li><a href="javascript:void(0)" data-theme="megna" class="megna-theme">6</a></li>
                    <li class="d-block m-t-30"><b>With Dark sidebar</b></li>
                    <li><a href="javascript:void(0)" data-theme="default-dark" class="default-dark-theme working">7</a>
                    </li>
                    <li><a href="javascript:void(0)" data-theme="green-dark" class="green-dark-theme">8</a></li>
                    <li><a href="javascript:void(0)" data-theme="red-dark" class="red-dark-theme">9</a></li>
                    <li><a href="javascript:void(0)" data-theme="blue-dark" class="blue-dark-theme">10</a></li>
                    <li><a href="javascript:void(0)" data-theme="purple-dark" class="purple-dark-theme">11</a></li>
                    <li><a href="javascript:void(0)" data-theme="megna-dark" class="megna-dark-theme ">12</a></li>
                </ul>
                <ul class="m-t-20 chatonline">
                    <li><b>Chat option</b></li>
                    <li>
                        <a href="javascript:void(0)"><img src="../assets/images/users/1.jpg" alt="user-img"
                                class="img-circle"> <span>Varun Dhavan <small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../assets/images/users/2.jpg" alt="user-img"
                                class="img-circle"> <span>Genelia Deshmukh <small
                                    class="text-warning">Away</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../assets/images/users/3.jpg" alt="user-img"
                                class="img-circle"> <span>Ritesh Deshmukh <small
                                    class="text-danger">Busy</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../assets/images/users/4.jpg" alt="user-img"
                                class="img-circle"> <span>Arijit Sinh <small class="text-muted">Offline</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../assets/images/users/5.jpg" alt="user-img"
                                class="img-circle"> <span>Govinda Star <small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../assets/images/users/6.jpg" alt="user-img"
                                class="img-circle"> <span>John Abraham<small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../assets/images/users/7.jpg" alt="user-img"
                                class="img-circle"> <span>Hritik Roshan<small
                                    class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../assets/images/users/8.jpg" alt="user-img"
                                class="img-circle"> <span>Pwandeep rajan <small
                                    class="text-success">online</small></span></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Right sidebar -->
    <!-- ============================================================== -->
@endsection
