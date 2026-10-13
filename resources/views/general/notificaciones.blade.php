@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row page-titles">
        <div class="col-md-5 col-8 align-self-center">
            <h3 class="text-themecolor m-b-0 m-t-0">Centro de Notificaciones</h3>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Notificaciones</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Notificaciones del Sistema</h4>
                    <h6 class="card-subtitle">Registro de avisos y notificaciones de novedades</h6>
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> No tienes notificaciones pendientes en este momento.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
