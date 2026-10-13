@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row page-titles">
        <div class="col-md-5 col-8 align-self-center">
            <h3 class="text-themecolor m-b-0 m-t-0">Módulo de Reportes</h3>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
                <li class="breadcrumb-item active">Reportes</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center p-5">
                    <div class="m-b-20">
                        <i class="fa fa-exclamation-triangle text-warning" style="font-size: 64px;"></i>
                    </div>
                    <h3 class="card-title text-dark">Página no disponible</h3>
                    <p class="card-text text-muted">
                        El módulo general de reportes centralizados se encuentra actualmente en desarrollo o no está disponible en este entorno.
                    </p>
                    <div class="m-t-20">
                        <a href="{{ route('home') }}" class="btn btn-info btn-rounded waves-effect waves-light">
                            <i class="fa fa-arrow-left"></i> Volver al Inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
