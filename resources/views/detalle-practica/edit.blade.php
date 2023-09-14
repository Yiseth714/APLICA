@extends('layouts.app')

@php
    $titulo = 'EDITAR DETALLES DE LA PRACTICA ASIGNADA';
@endphp

@section('content')
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Seguimiento a practicas</strong></li>
            <li class="breadcrumb-item active"><strong>Practia</strong></li>
            <li class="breadcrumb-item active"><strong> Editar Seguimiento</strong></li>
        </ol>
    </div>
</div>
    @includeif('partials.errors')
    <form method="POST" action="{{ route('detalle-practica.update', $detallePractica->id_detalle_practica) }}" role="form"
        enctype="multipart/form-data">
        <div class="card">
            <div class="card-body">
                @csrf
                {{ method_field('PATCH') }}
                @include('detalle-practica.form')
            </div>
        </div>
    </form>
@endsection
