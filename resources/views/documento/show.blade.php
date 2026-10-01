@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:window.history.back();"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Asistencia</strong></li>
                <li class="breadcrumb-item active"><strong>Ausentismo</strong></li>
                <li class="breadcrumb-item active"><strong>Documentos</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    @includeif('partials.errors')
    <form method="POST" action="{{ route('documentos.update', $documento->id_documento) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('documentos.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE DOCUMENTO</b></h4>
                        <h6 class="card-subtitle">Registro de documentos adjuntos vinculados a un usuario</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Id Documento</label>
                                    {{ Form::text('id_documento', $documento->id_documento, ['class' => 'form-control' . ($errors->has('id_programa') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Módulo Origen</label>
                                    {{ Form::text('origen', $documento->origen, ['class' => 'form-control' . ($errors->has('origen') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Usuario</label>
                                    {{ Form::text('id_usuario', $documento->usuario->id_usuario . '  ' . $documento->usuario->nombre . ' ' . $documento->usuario->apellido, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Nombre de documento</label>
                                    {{ Form::text('nombre', $documento->nombre, ['class' => 'form-control' . ($errors->has('id_programa') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Documento Adjunto</label>
                                    @if ($documento->url)
                                        @php
                                            $docUrl = route('documentos.descargar', $documento->id_documento);
                                            $extension = strtolower(pathinfo($documento->url, PATHINFO_EXTENSION));
                                        @endphp
                                        <div class="d-flex align-items-center mb-3">
                                            <a href="javascript:void(0)" onclick="verDocumentoModal('{{ $docUrl }}', '{{ $documento->nombre }}')" class="btn btn-success btn-sm mr-2" title="Previsualizar en modal">
                                                <i class="fa fa-search-plus"></i> Previsualizar Pantalla Completa
                                            </a>
                                            <a href="{{ $docUrl }}" target="_blank" class="btn btn-outline-primary btn-sm mr-2">
                                                <i class="fa fa-external-link"></i> Abrir en pestaña
                                            </a>
                                            <a href="{{ $docUrl }}" download class="btn btn-outline-secondary btn-sm">
                                                <i class="fa fa-download"></i> Descargar
                                            </a>
                                        </div>

                                        <div class="card border mt-2">
                                            <div class="card-header bg-light py-2">
                                                <strong>Vista previa del archivo:</strong> {{ $documento->nombre }}
                                            </div>
                                            <div class="card-body p-0 text-center" style="background-color: #f8f9fa;">
                                                @if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']))
                                                    <img src="{{ $docUrl }}" class="img-fluid p-3" style="max-height: 500px; object-fit: contain;" alt="{{ $documento->nombre }}">
                                                @elseif ($extension === 'pdf')
                                                    <iframe src="{{ $docUrl }}#toolbar=1" width="100%" height="550px" style="border: none;"></iframe>
                                                @else
                                                    <div class="py-4">
                                                        <i class="fa fa-file-text-o fa-3x text-muted mb-2"></i>
                                                        <p class="text-muted">Formato no visualizable directamente. Utiliza los botones de arriba para descargar.</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="alert alert-warning">No hay un archivo adjunto registrado para este documento.</div>
                                    @endif
                                </div>
                            </div>

                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Creado</label>
                                    {{ Form::text('created_at', $documento->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $documento->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $documento->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $documento->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
