@extends('layouts.app')

@php
    $titulo = 'FORMULARIO DE CREACIÓN DE USUARIO';
@endphp

@section('content')
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><a href="{{ route('practica.index') }}"><strong>Seguimineto a
                            practica</strong></a></li>
                <li class="breadcrumb-item active"><strong>Crear practica</strong></li>
                </li>
            </ol>
        </div>
    </div>

    @if ($message = Session::get('danger'))
        <div class="alert alert-danger" id="danger-message">
            <p>{{ $message }}</p>
        </div>
    @endif

    <script>
        setTimeout(function() {
            document.querySelectorAll('.alert.alert-danger').forEach(function(element) {
                element.style.display = 'none';
            });
        }, 5000);
    </script>

    <div class="row">
        <div class="col-md-12">
            @includeif('partials.errors')
            <div class="card card-default">
                <div class="card-body">
                    <form method="POST" action="{{ route('practicas.store') }}" role="form"
                        enctype="multipart/form-data">
                        @csrf
                        @include('practica.form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
