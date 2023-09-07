@extends('layouts.app')

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Comité Organizador</strong></li>
            <li class="breadcrumb-item active"><strong>Agenda</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
            
                         <a href="{{ route('agendas.index') }}" class="btn btn-circle btn-success float-right" data-placement="left" title="Regresar"><i class="fa fa-fw fa-undo"></i></a>
                    </div>
                    <h4 class="card-title"><b>CALENDARIO AGENDA</b></h4>
                    <h6 class="card-subtitle">Programación de eventos y actividades</h6>
                    <div class="">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card-body b-l calender-sidebar">
                                    <!-- <div id="calendar"></div> -->
                                    <div id="calendar_2"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection