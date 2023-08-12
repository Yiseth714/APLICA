@extends('layouts.app')

@php
    $titulo = 'FORMULARIO DE EDICIÓN DE USUARIO';
@endphp

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item">Gestión de Usuarios</li>
            <li class="breadcrumb-item active">Usuarios</li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('usuarios.update', $usuario->id_usuario) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('usuario.form')
                </div>
            </div>
        </form>

    </section>
@endsection