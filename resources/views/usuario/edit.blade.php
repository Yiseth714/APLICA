@extends('layouts.app')

@php
    $titulo = 'FORMULARIO DE EDICIÓN DE USUARIO';
@endphp

@section('content')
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