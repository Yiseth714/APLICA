@extends('layouts.app')

@php
    $titulo = "FORMULARIO PARA LA CREACIÓN DE NOVEDADES DE AMBIENTE"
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
            <li class="breadcrumb-item active"><strong>Tipos de Novedad</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}
        <div class="row">
            <div class="col-md-12">
                @includeif('partials.errors')
                <div class="card card-default">
                    <div class="card-body">
                        <form method="POST" action="{{ route('tipo_nov_ambientes.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            @include('tipo-nov-ambiente.form')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    {{-- </section> --}}
@endsection
