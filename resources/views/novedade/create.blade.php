@extends('layouts.app')

@php
    $titulo = 'FORMULARIO PARA LA CREACIÓN DE UNA NUEVA NOVEDAD';
    $modo = 'Crear';
@endphp

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Asistencia</strong></li>
                <li class="breadcrumb-item active"><strong>Ausentismo</strong></li>
                <li class="breadcrumb-item active"><strong>Novedades</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-md-12">
            @includeif('partials.errors')
            <div class="card card-default">
                <div class="card-body">
                    <form method="POST" action="{{ route('novedades.store') }}" role="form"
                        enctype="multipart/form-data">
                        @csrf
                        @include('novedade.form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
