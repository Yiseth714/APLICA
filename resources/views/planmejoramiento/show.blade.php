@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Comité</strong></li>
                <li class="breadcrumb-item active"><strong>Plan de Mejoramiento</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->

    @includeif('partials.errors')
    <form method="POST" action="{{ route('planmejoramientos.update', $planmejoramiento->id_plan_mejoramiento) }}" role="form" enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('planmejoramientos.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>PLAN DE MEJORAMIENTO</b></h4>
                        <h6 class="card-subtitle">Seguimiento al plan de actividades para el mejoramiento del aprendiz</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Registro</label>
                                    {{ Form::text('id_plan_mejoramiento', $planmejoramiento->id_plan_mejoramiento, ['class' => 'form-control' . ($errors->has('id_plan_mejoramiento') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;" class="control-label">Fecha de entrega</label>
                                    {{ Form::date('fecha_entrega', $planmejoramiento->fecha_entrega, ['class' => 'form-control' . ($errors->has('fecha_entrega') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Comité y Aprendiz vinculado</label>
                                    {{ Form::text('id_comite', $planmejoramiento->id_comite . ' - ' . $planmejoramiento->comite->motivocitacione->usuarios->id_usuario . ' - ' . $planmejoramiento->comite->motivocitacione->usuarios->nombre . ' ' . $planmejoramiento->comite->motivocitacione->usuarios->apellido, ['class' => 'form-control' . ($errors->has('id_comite') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label style="font-weight: bold; color: #979b9b;" class="control-label text-left col-md-3">Actividad a realizar</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('actividad', $planmejoramiento->actividad, ['class' => 'form-control' . ($errors->has('actividad') ? ' is-invalid' : ''), 'placeholder' => '', 'style' => 'width:100%; height:100px;', 'readOnly']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Persona responsable</label>
                                    {{ Form::text('responsable', $planmejoramiento->responsable . ' - ' . $planmejoramiento->responsablePlan->nombre . ' ' . $planmejoramiento->responsablePlan->apellido, ['class' => 'form-control' . ($errors->has('responsable') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">¿Actividad terminada?</label>
                                    <hr style="border: 0; border-top: 2px solid rgb(229, 235, 239); margin: 0; padding: 0;">
                                    <div class="form-check text-center">
                                        <label class="custom-control custom-radio">
                                            <input id="aprobado" name="aprobado" type="radio" value="S"
                                                {{ old('aprobado') === 'S' || $planmejoramiento->aprobado === 'S' ? 'checked' : '' }}
                                                class="custom-control-input">
                                            <span class="custom-control-indicator"></span>
                                            <span class="custom-control-description">Si, finalizada con éxito</span>
                                        </label>
                                        <label class="custom-control custom-radio">
                                            <input id="aprobado" name="aprobado" type="radio" value="N"
                                                {{ old('aprobado') === 'N' || $planmejoramiento->aprobado === 'N' ? 'checked' : '' }}
                                                class="custom-control-input">
                                            <span class="custom-control-indicator"></span>
                                            <span class="custom-control-description">No se ha entregado</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Evidencia / Documento del Plan de Mejoramiento</label>
                                    @if ($documento && (!empty($documento->url) || !empty($documento->archivo)))
                                        @php
                                            $planDocUrl = route('documentos.descargar', $documento->id_documento);
                                            $planDescargarUrl = route('documentos.forzarDescargar', $documento->id_documento);
                                            $planExt = strtolower(pathinfo($documento->url ?: $documento->nombre, PATHINFO_EXTENSION));
                                        @endphp
                                        <div class="d-flex align-items-center mb-2">
                                            <a href="javascript:void(0)" onclick="verDocumentoModal('{{ $planDocUrl }}', '{{ $documento->nombre }}', '{{ $planExt }}')" class="btn btn-success btn-sm mr-2" title="Previsualizar">
                                                <i class="fa fa-search-plus"></i> Previsualizar ({{ $documento->nombre }})
                                            </a>
                                            <a href="{{ $planDocUrl }}" target="_blank" class="btn btn-outline-primary btn-sm mr-2">
                                                <i class="fa fa-external-link"></i> Abrir en pestaña
                                            </a>
                                            <a href="{{ $planDescargarUrl }}" class="btn btn-outline-secondary btn-sm">
                                                <i class="fa fa-download"></i> Descargar
                                            </a>
                                        </div>
                                    @else
                                        <h6 class="card-subtitle" style="color:#979b9b;">No se adjuntó evidencia documental para este plan de mejoramiento</h6>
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
                                    {{ Form::text('created_at', $planmejoramiento->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $planmejoramiento->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $planmejoramiento->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $planmejoramiento->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

