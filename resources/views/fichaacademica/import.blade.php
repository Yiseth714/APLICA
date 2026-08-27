@extends('layouts.app')

@php
    $titulo = 'IMPORTAR FICHA ACADEMICA DESDE DF-14';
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
                <li class="breadcrumb-item active"><strong>Fichas Académicas</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    @if ($message = Session::get('success'))
        <div class="alert alert-success" id="success-message">
            {{ $message }}
        </div>
    @endif
    @if ($message = Session::get('error'))
        <div class="alert alert-danger" id="error-message">
            {{ $message }}
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" id="error-message">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('df14') }}" method="POST" enctype="multipart/form-data">
                        <div class="card-header bg-success">
                            <h4 class="m-b-0 text-white">Crear o actualizar ficha académicas y aprendíces a través del DF-14</h4>
                        </div>
                        <br>
                        @csrf
                        <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
                                class="fa fa-save"></i></button>
                        <a href="{{ route('fichaacademicas.index') }}" class="btn btn-circle btn-success float-right mr-2"
                            data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        {{-- <div class="row p-t-20"> --}}
                        <div class="col-md-6">
                            <div class="form-group">
                               
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label> Documento a cargar - <b>(DF-14 Matriculados Detallado)</b></label>
                                <h6 class="card-title">Este documento debe incluir el siguiente encabezado.</h6>
                                <img src="{{ asset('assets/images/df-14.png') }}" class="img-thumbnail" alt="Encabezado del Formato DF-14" width="100%">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label> <b>IMPORTANTE</b></label>
                                <h6 class="card-title">Antes de cargar el documento se debe depurar su contenido: Para la columna ESTADO_FICHA (En ejecucion) y para ESTADO_APRENDIZ (Formacion).</h6>
                                <h6 class="card-title">(Carga acá tú documento)</h6>
                                <input type="file" id="input-file-now" class="dropify" name="file" required />
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
