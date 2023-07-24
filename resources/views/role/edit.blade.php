@extends('layouts.app')

@php
    $titulo = "EDITAR ROL DE USUARIO"
@endphp

@section('content')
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