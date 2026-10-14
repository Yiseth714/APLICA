@extends('layouts.app')

@php
    $titulo = 'EDITAR LA ASISTENCIA';
@endphp

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Asistencia</strong></li>
                <li class="breadcrumb-item active"><strong>Asistencia</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->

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

    @if ($message = Session::get('success'))
        <div class="alert alert-success" id="success-message">
            <p>{{ $message }}</p>
        </div>
    @endif
    <script>
        setTimeout(function() {
            document.querySelectorAll('.alert.alert-success').forEach(function(element) {
                element.style.display = 'none';
            });
        }, 5000);
    </script>

    @if ($message = Session::get('warning'))
        <div class="alert alert-warning" id="warning-message">
            <p>{{ $message }}</p>
        </div>
    @endif
    <script>
        setTimeout(function() {
            document.querySelectorAll('.alert.alert-warning').forEach(function(element) {
                element.style.display = 'none';
            });
        }, 10000);
    </script>

    @includeif('partials.errors')
    <form method="POST" action="{{ route('asistencias.update', $asistencia->id_asistencia) }}" role="form"
        enctype="multipart/form-data" id="form-asistencia">
        <div class="card ">
            <div class="card-body">
                @csrf
                {{ method_field('PATCH') }}
                @include('asistencia.form')
            </div>
        </div>
    </form>
@endsection
