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
                                    <label style="font-weight: bold; color: #979b9b;">Documento</label>
                                    <div class="d-flex align-items-center">
                                        <a href="{{ asset('storage/' . $documento->url) }}" target="_blank" class="mr-2">
                                            <i class="fa fa-folder-open"></i>
                                        </a>
                                        <span style="font-size: 1.4em;" title="Haga clic para abrir el documento">
                                            <a href="{{ asset('storage/' . $documento->url) }}"
                                                target="_blank">{{ $documento->nombre }}</a>
                                        </span>
                                    </div>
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
