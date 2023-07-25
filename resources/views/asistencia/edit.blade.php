@extends('layouts.app')

@php
    $titulo = "EDITAR LA ASISTENCIA"
@endphp

@section('content')
    <section class="content container-fluid">
        
        @includeif('partials.errors')
        <form method="POST" action="{{ route('asistencias.update', $asistencia->id_asistencia) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('asistencia.form')
                </div>
            </div>
        </form>

    </section>
@endsection
