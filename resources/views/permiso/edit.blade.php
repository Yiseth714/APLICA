@extends('layouts.app')

@php
    $titulo = "EDITAR PERMISO DE USUARIO"
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('permisos.update', $permiso->id_permiso) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('permiso.form')
                </div>
            </div>
        </form>

    </section>
@endsection