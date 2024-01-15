@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Ambientes</strong></li>
                <li class="breadcrumb-item"><strong>Asignacion de Ambientes</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('asignacion_ambientes.update', $asignacion_ambiente->id_asignacion_ambiente) }}"
        role="form" enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('asignacion_ambientes.index') }}"
                                class="btn btn-circle btn-success float-right mr-2" data-placement="left"
                                title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE ASIGNACION DE AMBIENTES</b></h4>
                        <h6 class="card-subtitle">Asignacion de ambientes</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Código de Asignación</label>
                                    {{ Form::text('id_asignacion_ambiente', $asignacion_ambiente->id_asignacion_ambiente, ['class' => 'form-control' . ($errors->has('id_asignacion_ambiente') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;"
                                        class="control-label">Solicitante</label>
                                    <input type="text" class="form-control"
                                        value="{{ $usuarios[$asignacion_ambiente->solicitante] }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;" class="control-label">Ambiente</label>
                                    <input type="text" class="form-control"
                                        value="{{ $ambientes[$asignacion_ambiente->id_ambiente] }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Fecha</label>
                                    {{ Form::date('fecha', $asignacion_ambiente->fecha, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                    {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;" class="control-label">Hora de
                                        ingreso</label>
                                    {{ Form::text('horaI', $asignacion_ambiente->horaI, ['class' => 'form-control' . ($errors->has('horaI') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                    {!! $errors->first('horaI', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;" class="control-label">Hora de
                                        salida</label>
                                    {{ Form::text('horaS', $asignacion_ambiente->horaS, ['class' => 'form-control' . ($errors->has('horaS') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                    {!! $errors->first('horaS', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">¿Acepta el inventario?</label>
                                    {{ Form::text('aceptado', $asignacion_ambiente->aceptado === 'S' ? 'Si, acepto a conformidad' : 'No acepto', ['class' => 'form-control' . ($errors->has('aceptado') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label style="font-weight: bold; color: #979b9b;" class="control-label text-left col-md-3">Observaciones generales de la asignación</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('observacion', $asignacion_ambiente->observacion, ['class' => 'form-control' . ($errors->has('observacion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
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
                                    {{ Form::text('created_at', $asignacion_ambiente->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $asignacion_ambiente->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $asignacion_ambiente->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $asignacion_ambiente->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
