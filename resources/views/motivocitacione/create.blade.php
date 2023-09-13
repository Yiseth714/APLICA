@extends('layouts.app')

@php
    $titulo = 'FORMULARIO PARA LA CREACIÓN DE UNA NUEVA SOLICITUD DE COMITÉ';
@endphp

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Comité Organizador</strong></li>
            <li class="breadcrumb-item active"><strong>Solicitud</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->

        <div class="row">
            <div class="col-md-12">
                @includeif('partials.errors')
                <div class="card card-default">
                    <div class="card-body">
                        <form method="POST" action="{{ route('motivocitaciones.store') }}" role="form"
                            enctype="multipart/form-data">
                            @csrf
                            @include('motivocitacione.form')
                        </form>
                    </div>
                </div>
            </div>
        </div>
@endsection
