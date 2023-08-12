@extends('layouts.app')

@php
    $titulo = "EDITAR ROL DE USUARIO"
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
            <li class="breadcrumb-item active">Perfiles y Roles</li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('roles.update', $role->id_rol) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('role.form')
                </div>
            </div>
        </form>

    </section>
@endsection