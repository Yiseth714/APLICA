@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    {{-- <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Asistencia</strong></li>
                <li class="breadcrumb-item active"><strong>Areas</strong></li>
            </ol>
        </div>
    </div> --}}
    <!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('deserciones.update', $deserciones->id_desercion) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('deserciones.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO RUTA DE DESERCIÓN DE LOS APRENDICES</b></h4>
                        <h6 class="card-subtitle">Seguimiento aprendices</h6>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Id Ruta Deserción</label>
                                    {{ Form::text('id_desercion', $deserciones->id_desercion, ['class' => 'form-control' . ($errors->has('id_desercion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Usuario</label>
                                    {{ Form::text('id_usuario', $deserciones->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-12">Situación de riesgo que presenta el
                                        aprendiz</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('situacion_riesgo', $deserciones->situacion_riesgo, ['class' => 'form-control' . ($errors->has('situacion_riesgo') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-12">Causa o causas que originan la
                                        situación de riesgo</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('causa_situacion_riesgo', $deserciones->causa_situacion_riesgo, ['class' => 'form-control' . ($errors->has('causa_situacion_riesgo') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>¿Escaló el caso según la ruta de atención establecida?</label>
                                    {{ Form::text('escala_caso', $deserciones->escala_caso === 'S' ? 'Si' : 'No', ['class' => 'form-control' . ($errors->has('escala_caso') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">¿Escaló el caso según la ruta de atención
                                        establecida?</label>
                                    <div class="form-check">
                                        <label class="custom-control custom-radio">
                                            <input id="escala_caso" name="escala_caso" type="radio" value="S"
                                                {{ old('escala_caso') === 'S' || $deserciones->escala_caso === 'S' ? 'checked' : '' }}
                                                class="custom-control-input">
                                            <span class="custom-control-indicator"></span>
                                            <span class="custom-control-description">Si</span>
                                        </label>
                                        <label class="custom-control custom-radio">
                                            <input id="escala_caso" name="escala_caso" type="radio" value="N"
                                                {{ old('escala_caso') === 'N' || $deserciones->escala_caso === 'N' ? 'checked' : '' }}
                                                class="custom-control-input">
                                            <span class="custom-control-indicator"></span>
                                            <span class="custom-control-description">No</span>
                                        </label>
                                        {!! $errors->first('escala_caso', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>¿A quien lo escaló?</label>
                                    {{ Form::text('persona_recibe_caso', $deserciones->persona_recibe_caso, ['class' => 'form-control' . ($errors->has('persona_recibe_caso') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                    {{-- {!! $errors->first('persona_recibe_caso', '<div class="invalid-feedback">Este campo es requerido</div>') !!} --}}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-12">En general que acciones de la ruta se
                                        adelantaron con el
                                        aprendiz</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('acciones_adelantadas', $deserciones->acciones_adelantadas, ['class' => 'form-control' . ($errors->has('acciones_adelantadas') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-12">Estado del aprendiz en la formación al
                                        finalizar el
                                        trimestre</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('estado_aprendiz_final_trimestre', $deserciones->estado_aprendiz_final_trimestre, ['class' => 'form-control' . ($errors->has('estado_aprendiz_final_trimestre') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>


                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Creado</label>
                                    {{ Form::text('created_at', $deserciones->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Actualizado</label>
                                    {{ Form::text('updated_at', $deserciones->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Modificado</label>
                                    {{ Form::text('usermod_at', $deserciones->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Estado</label>
                                    {{ Form::text('status_at', $deserciones->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
