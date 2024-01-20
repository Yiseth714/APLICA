@extends('layouts.app')

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Gestión de Usuarios</strong></li>
            <li class="breadcrumb-item active"><strong>Mis Estados</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
<!-- Stats box -->
<!-- ============================================================== -->
<div class="row">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex">
                    <div class="m-r-20 align-self-center"><img src="{{ asset('assets/images/icon/retardo.png') }}" alt="Income" /></div>
                    <div class="align-self-center">
                        <h6 class="text-muted m-t-10 m-b-0"><b>Total Retardos</b></h6>
                        <h2 class="m-t-0">0</h2></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex">
                    <div class="m-r-20 align-self-center"><img src="{{ asset('assets/images/icon/excusa.png') }}" alt="Income" /></div>
                    <div class="align-self-center">
                        <h6 class="text-muted m-t-10 m-b-0"><b>Total Excusas</b></h6>
                        <h2 class="m-t-0">3</h2></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex">
                    <div class="m-r-20 align-self-center"><img src="{{ asset('assets/images/icon/fuga.png') }}" alt="Income" /></div>
                    <div class="align-self-center">
                        <h6 class="text-muted m-t-10 m-b-0"><b>Total Fugas</b></h6>
                        <h2 class="m-t-0">0</h2></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex">
                    <div class="m-r-20 align-self-center"><img src="{{ asset('assets/images/icon/falla.png') }}" alt="Income" /></div>
                    <div class="align-self-center">
                        <h6 class="text-muted m-t-10 m-b-0"><b>Total Faltas</b></h6>
                        <h2 class="m-t-0">0</h2></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ============================================================== -->
<!-- Sales overview chart -->
<!-- ============================================================== -->
<div class="row">
    <div class="col-lg-6 col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex">
                    <div>
                        <h3 class="card-title m-b-5"><span class="lstick"></span>Novedades </h3>
                    </div>
                    <div class="ml-auto">
                        <select class="custom-select b-0">
                            <option selected="">Junio 2023</option>
                            <option value="1">Julio 2023</option>
                            <option value="2">Agosto 2023</option>
                            <option value="3">Septiembre 2023</option>
                        </select>
                    </div>
                </div>
                <div id="sales-overview2" class="p-relative" style="height:360px;"></div>
                <div class="stats-bar">
                    <div class="row text-center">
                        <div class="col-lg-4 col-md-4">
                            <div class="p-20">
                                <h6 class="m-b-0">Sin Justificar</h6>
                                <h3 class="m-b-0">0</h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="p-20">
                                <h6 class="m-b-0">Mes en Curso</h6>
                                <h3 class="m-b-0">1</h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="p-20">
                                <h6 class="m-b-0">Acumuladas</h6>
                                <h3 class="m-b-0">3</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex">
                    <div>
                        <h3 class="card-title m-b-5"><span class="lstick"></span>Asistencia</h3>
                    </div>
                    <div class="ml-auto">
                        <select class="custom-select b-0">
                            <option selected="">Junio 2023</option>
                            <option value="1">Julio 2023</option>
                            <option value="2">Agosto 2023</option>
                            <option value="3">Septiembre 2023</option>
                        </select>
                    </div>
                </div>
                <div id="ct-sales3-chart" class="p-relative" style="height:360px;"></div>
                <div class="stats-bar">
                    <div class="row text-center">
                        <div class="col-lg-4 col-md-4">
                            <div class="p-20">
                                <h6 class="m-b-0">Participación</h6>
                                <h3 class="m-b-0">95%</h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="p-20">
                                <h6 class="m-b-0">Ausentismo</h6>
                                <h3 class="m-b-0">5%</h3>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="p-20">
                                <h6 class="m-b-0">Sin Justificar</h6>
                                <h3 class="m-b-0">0%</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection