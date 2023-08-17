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
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('df14') }}" method="POST" enctype="multipart/form-data">
                        <div class="card-header bg-success">
                            <h4 class="m-b-0 text-white">Crear ficha a través del DF-14</h4>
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
                                <label> Documento DF-14</label>
                                <h6 class="card-title">(Carga acá tú documento)</h6>
                                <input type="file" id="input-file-now" class="dropify" name="file" required />
                            </div>
                        </div>
                        {{-- </div> --}}
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- </section> --}}
@endsection
