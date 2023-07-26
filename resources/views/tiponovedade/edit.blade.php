@extends('layouts.app')

@php
    $titulo = "EDITAR EL TIPO DE NOVEDAD"
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('tiponovedades.update', $tiponovedade->id_tipo_novedad) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('tiponovedade.form')
                </div>
            </div>
        </form>

    </section>
@endsection