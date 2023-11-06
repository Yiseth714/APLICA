@extends('layouts.app')

@php
    $titulo = "EDITAR VISITA";
    $modo = "Editar";
@endphp

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Seguimiento Prácticas</strong></li>
            <li class="breadcrumb-item active"><strong>Visitas</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->

        @includeif('partials.errors')
        <form method="POST" action="{{ route('visitas.update', $visita->id_visita) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('visita.form')
                </div>
            </div>
        </form>
@endsection
