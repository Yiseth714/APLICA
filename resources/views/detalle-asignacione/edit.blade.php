@extends('layouts.app')

@php
    $titulo = "EDITAR NOVEDADES DE AMBIENTE"
@endphp

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Ambientes</strong></li>
            <li class="breadcrumb-item"><strong>Detalle de asignacione</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->

        @includeif('partials.errors')
        <form method="POST" action="{{ route('detalle_asignacion_ambientes.update', $detalle_asignaciones->id_detalle_asignacion) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('detalle-asignacione.form')
                </div>
            </div>
        </form>
@endsection