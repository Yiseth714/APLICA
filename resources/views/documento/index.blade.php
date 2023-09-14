@extends('layouts.app')

@php
    $filtro = 'Documentos';
@endphp

@php
    $status_at = 'Documentos';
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
            <li class="breadcrumb-item active"><strong>Ausentismo</strong></li>
            <li class="breadcrumb-item active"><strong>Documentos</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('documentos.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear Documento"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE DOCUMENTOS ADJUNTOS</b></h4>
                    <h6 class="card-subtitle">Registro de documentos adjuntos vinculados a novedades de asistencia</h6>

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

                    <div class="table-responsive m-t-40 pb-2">
                        <table id="example23" class="display nowrap table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th><b>Id</b></th>
                                    <th><b>Novedad</b></th>
                                    <th><b>Nombre</b></th>
                                    {{-- <th><b>Url</b></th> --}}
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documentos as $documento)
                                    <tr>
                                        <td>{{ $documento->id_documento }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $documento->id_novedad }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $documento->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        {{-- <td>{{ $documento->url }}</td> --}}
                                        <td>{{ $documento->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $documento->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                             <div style="text-align:center">
                                                <a href="{{ route('documentos.show', $documento->id_documento) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('documentos.edit', $documento->id_documento) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusDocu', {{ $documento->id_documento }})"><i
                                                        class="fa fa-fw fa-trash"
                                                        style="font-size:20px;color:#C14061;"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
