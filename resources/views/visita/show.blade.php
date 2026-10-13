@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Seguimiento Prácticas</strong></li>
                <li class="breadcrumb-item active"><strong>Visitas</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->

    @includeif('partials.errors')
    <form method="POST" action="{{ route('visitas.update', $visita->id_visita) }}" role="form" enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('visitas.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE VISITAS SEGUIMIENTO A PRACTICAS</b></h4>
                        <h6 class="card-subtitle">Visitas de control y seguimiento</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Registro</label>
                                    {{ Form::text('id_visita', $visita->id_visita, ['class' => 'form-control' . ($errors->has('id_visita') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Fecha de Visita</label>
                                    {{ Form::date('fecha', $visita->nomfechabre, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Id de usuario y nombre completo</label>
                                    {{ Form::text('id_usuario', $visita->usuario->id_usuario . '  ' . $visita->usuario->nombre . ' ' . $visita->usuario->apellido, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), $errors->has('id_usuario') ? ' is-invalid' : '', 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label style="font-weight: bold; color: #979b9b;" class="control-label text-left col-md-3">Atendido por</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('atendido', $visita->atendido, ['class' => 'form-control' . ($errors->has('atendido') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label style="font-weight: bold; color: #979b9b;" class="control-label text-left col-md-3">Observaciones</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('observaciones', $visita->observaciones, ['class' => 'form-control' . ($errors->has('observaciones') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Documento de la visita</label>
                                    @if ($documento && (!empty($documento->url) || !empty($documento->archivo)))
                                        @php
                                            $visitaDocUrl = route('documentos.descargar', $documento->id_documento);
                                            $visitaDescargarUrl = route('documentos.forzarDescargar', $documento->id_documento);
                                            $visitaExt = strtolower(pathinfo($documento->url ?: $documento->nombre, PATHINFO_EXTENSION));
                                        @endphp
                                        <div class="d-flex align-items-center mb-2">
                                            <a href="javascript:void(0)" onclick="verDocumentoModal('{{ $visitaDocUrl }}', '{{ $documento->nombre }}', '{{ $visitaExt }}')" class="btn btn-success btn-sm mr-2" title="Previsualizar">
                                                <i class="fa fa-search-plus"></i> Previsualizar ({{ $documento->nombre }})
                                            </a>
                                            <a href="{{ $visitaDocUrl }}" target="_blank" class="btn btn-outline-primary btn-sm mr-2">
                                                <i class="fa fa-external-link"></i> Abrir en pestaña
                                            </a>
                                            <a href="{{ $visitaDescargarUrl }}" class="btn btn-outline-secondary btn-sm">
                                                <i class="fa fa-download"></i> Descargar
                                            </a>
                                        </div>
                                    @else
                                        <h6 class="card-subtitle" style="color:#979b9b;">No se adjuntó documento para esta visita</h6>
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
                                    {{ Form::text('created_at', $visita->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $visita->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $visita->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $visita->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
