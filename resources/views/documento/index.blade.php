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
                        @if (!request()->route()->hasParameter('id_usuario'))
                            @include('general.filtros.index')
                        @endif

                        @if (request()->route()->hasParameter('id_usuario'))
                            <a href="javascript:window.history.back();" class="btn btn-circle btn-success mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-arrow-left"></i>
                            </a>
                        @endif
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE DOCUMENTOS ADJUNTOS</b></h4>
                    <h6 class="card-subtitle">Registro de documentos adjuntos vinculados a un usuario</h6>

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
                                    <th style="text-align:center;"><b>Id</b></th>
                                    <th><b>Usuario</b></th>
                                    <th><b>Origen</b></th>
                                    <th><b>Nombre</b></th>
                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documentos as $documento)
                                    <tr>
                                        <td style="text-align:center;">{{ $documento->id_documento }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $documento->usuario->nombre }} {{ $documento->usuario->apellido }} - {{ $documento->id_usuario }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $documento->origen }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                            @if(!empty($documento->url))
                                                <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $documento->id_documento) }}', '{{ $documento->nombre }}', '{{ pathinfo($documento->url, PATHINFO_EXTENSION) }}')" class="text-primary font-weight-bold" title="Previsualizar documento">
                                                    <i class="fa fa-file-text-o text-success mr-1"></i> {{ $documento->nombre }}
                                                </a>
                                            @else
                                                {{ $documento->nombre }}
                                            @endif
                                            &nbsp;&nbsp;
                                        </td>
                                        <td>
                                            <div style="text-align:right">
                                                @if(!empty($documento->url))
                                                    <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $documento->id_documento) }}', '{{ $documento->nombre }}', '{{ pathinfo($documento->url, PATHINFO_EXTENSION) }}')" title="Previsualizar en pantalla">
                                                        <i class="fa fa-fw fa-search-plus" style="font-size:20px;color:#00897b;margin-right:5px;"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('documentos.show', $documento->id_documento) }}" title="Detalles"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('documentos.edit', $documento->id_documento) }}" title="Editar"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusDocu', {{ $documento->id_documento }})" title="Inactivar"><i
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
