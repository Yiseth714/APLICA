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
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('ambientes.update', $ambiente->id_ambiente) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('ambientes.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE AMBIENTES</b></h4>
                        <h6 class="card-subtitle">Ambientes formativos de la Institución</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Código del Ambiente</label>
                                    {{ Form::text('id_ambiente', $ambiente->id_ambiente, ['class' => 'form-control' . ($errors->has('id_ambiente') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Nombre del Ambiente</label>
                                    {{ Form::text('nombre', $ambiente->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Localización</label>
                                    {{ Form::text('localizacion', $ambiente->localizacion, ['class' => 'form-control' . ($errors->has('localizacion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Tipo Ambiente</label>
                                    <div class="form-check">
                                        <label class="custom-control custom-radio">
                                            <input id="tipo_ambiente_externo" name="tipo_ambiente" type="radio"
                                                {{ $ambiente->tipo_ambiente === 'E' ? 'checked' : '' }}
                                                class="custom-control-input" value="E" disabled>
                                            <span class="custom-control-indicator"></span>
                                            <span class="custom-control-description">Externo</span>
                                        </label><br>
                                        <label class="custom-control custom-radio">
                                            <input id="tipo_ambiente_interno" name="tipo_ambiente" type="radio"
                                                {{ $ambiente->tipo_ambiente === 'I' ? 'checked' : '' }}
                                                class="custom-control-input" value="I" disabled>
                                            <span class="custom-control-indicator"></span>
                                            <span class="custom-control-description">Interno</span>
                                        </label>
                                        {!! $errors->first('tipo_ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Estado del Ambiente</label>
                                    <div class="form-check">
                                        <label class="custom-control custom-radio">
                                            <input id="estado_ambiente_habilitado" name="estado_ambiente" type="radio"
                                                {{ $ambiente->estado_ambiente === 'H' ? 'checked' : '' }}
                                                class="custom-control-input" value="H" disabled>
                                            <span class="custom-control-indicator"></span>
                                            <span class="custom-control-description">Habilitado</span>
                                        </label><br>
                                        <label class="custom-control custom-radio">
                                            <input id="estado_ambiente_inhabilitado" name="estado_ambiente" type="radio"
                                                {{ $ambiente->estado_ambiente === 'I' ? 'checked' : '' }}
                                                class="custom-control-input" value="I" disabled>
                                            <span class="custom-control-indicator"></span>
                                            <span class="custom-control-description">Inhabilitado</span>
                                        </label>
                                        {!! $errors->first('estado_ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3" style="font-weight: bold; color: #979b9b;">Descripción</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('descripcion', $ambiente->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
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
                                    {{ Form::text('created_at', $ambiente->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $ambiente->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $ambiente->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $ambiente->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
