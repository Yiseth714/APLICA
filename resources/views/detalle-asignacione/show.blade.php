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
                <li class="breadcrumb-item"><strong>Novedades de asignacion</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('detalle_asignacion_ambientes.update', $detalle_asignaciones->id_detalle_asignacion) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('detalle_asignacion_ambientes.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE NOVEDADES DE ASIGNACION</b></h4>
                        <h6 class="card-subtitle">Novedades de asignacion</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Id</label>
                                    {{ Form::text('id_detalle_asignacion', $detalle_asignaciones->id_detalle_asignacion, ['class' => 'form-control' . ($errors->has('id_detalle_asignacion') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Fue verificado?</label>
                                    <select class="form-control {{ $errors->has('verificacion') ? 'is-invalid' : ''}}" name="verificacion" disabled>
                                        <option value="si" {{ old('verificacion', $detalle_asignaciones->verificacion) === 'si' ? 'selected' : '' }}>Sí</option>
                                        <option value="no" {{ old('verificacion', $detalle_asignaciones->verificacion) === 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    {!! $errors->first('verificacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Asignación ambiente</label>
                                    {{ Form::select('id_asignacion_ambiente', $asignacion_ambientes, $detalle_asignaciones->id_asignacion_ambiente, ['class' => 'form-control' . ($errors->has('id_asignacion_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Asignacion', 'disabled']) }}
                                    {!! $errors->first('id_asignacion_ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Número de placa y descripción</label>
                                    {{ Form::select('id_numero_placa', $inventarios, $detalle_asignaciones->id_numero_placa, ['class' => 'form-control' . ($errors->has('id_numero_placa') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Placa', 'disabled']) }}
                                    {!! $errors->first('id_numero_placa', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Tipo de novedad</label>
                                    {{ Form::select('id_tipo_novedad', $tipo_nov_ambientes, $detalle_asignaciones->id_tipo_novedad, ['class' => 'form-control' . ($errors->has('id_tipo_novedad') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Tipo de novedad', 'disabled']) }}
                                    {!! $errors->first('id_tipo_novedad	', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label></label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3" style="font-weight: bold; color: #979b9b;">Novedad reportada</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('novedad', $detalle_asignaciones->novedad, ['class' => 'form-control' . ($errors->has('novedad') ? ' is-invalid' : ''), 'placeholder' => '', 'style' => 'width:100%; height:100px;', 'disabled']) }}
                                        {!! $errors->first('novedad', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3" style="font-weight: bold; color: #979b9b;">Solución aplicada</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('solucion', $detalle_asignaciones->solucion, ['class' => 'form-control' . ($errors->has('solucion') ? ' is-invalid' : ''), 'placeholder' => '', 'style' => 'width:100%; height:100px;', 'disabled']) }}
                                        {!! $errors->first('solucion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Creado</label>
                                    {{ Form::text('created_at', $detalle_asignaciones->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $detalle_asignaciones->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $detalle_asignaciones->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $detalle_asignaciones->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection