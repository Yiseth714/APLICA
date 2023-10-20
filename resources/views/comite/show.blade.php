@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Comité Organizador</strong></li>
                <li class="breadcrumb-item active"><strong>Comité</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->

    @includeif('partials.errors')
    <form method="POST" action="{{ route('comites.update', $comite->id_comite) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('comites.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE COMITES</b></h4>
                        <h6 class="card-subtitle">Información del Comité</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Id</label>
                                    {{ Form::text('id_comite', $comite->id_comite, ['class' => 'form-control' . ($errors->has('id_comite') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado Comité</label>
                                    <input type="text" class="form-control"
                                        value="{{ $estadocomites[$comite->id_estado_comite] }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Instructor Solicitante</label>
                                    <input type="text" class="form-control"
                                        value="{{ $comite->motivocitaciones->solicitante }} - {{ $comite->motivocitaciones->solicitanteUsuario->nombre }} {{ $comite->motivocitaciones->solicitanteUsuario->apellido }}"
                                        disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Aprendiz Vinculado</label>
                                    <input type="text" class="form-control"
                                        value="{{ $comite->motivocitaciones->id_usuario }} - {{ $comite->motivocitaciones->usuarios->nombre }} {{ $comite->motivocitaciones->usuarios->apellido }}"
                                        disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Fecha Inicio</label>
                                    {{ Form::date('finicio', $comite->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Hora
                                        Inicio</label>
                                    {{ Form::text('hora', $comite->hora, ['class' => 'form-control' . ($errors->has('hora') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Decisión Comité</label>
                                    <input type="text" class="form-control"
                                        value="{{ $tipodecisiones[$comite->id_tipo_decision] }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3"
                                        style="font-weight: bold; color: #979b9b;">Reglamento</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('reglamento', $comite->reglamento, ['class' => 'form-control' . ($errors->has('reglamento') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar los apartados del reglamento', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3"
                                        style="font-weight: bold; color: #979b9b;">Descargos</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('descargos', $comite->descargos, ['class' => 'form-control' . ($errors->has('descargos') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3"
                                        style="font-weight: bold; color: #979b9b;">Decisiones a llevar a cabo</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('decision', $comite->decision, ['class' => 'form-control' . ($errors->has('decision') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3"
                                        style="font-weight: bold; color: #979b9b;">Apelación</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('apelacion', $comite->apelacion, ['class' => 'form-control' . ($errors->has('apelacion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>
                        <h4 class="card-title"><b>PARTES VINCULADAS AL COMITÉ</b></h4>
                        <div class="row">
                            <div class="table-responsive">
                                <div class="demo-checkbox">
                                    <table class="table color-table info-table">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;">Id Usuario</th>
                                                <th style="text-align:center;">Parte Vinculada</th>
                                                <th>Estado</th>
                                                <th style="text-align:center;">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody id="user-input-container">
                                            {{-- {{ dd($partes) }} --}}
                                            @foreach ($partes as $parte)
                                                <tr>
                                                    <td style="text-align:center;">{{ $parte->id_usuario }}</td>
                                                    <td style="text-align:center;">{{ $parte->nombre }}
                                                        {{ $parte->apellido }}</td>
                                                    <td class='status_at_text'>{{ $parte->status_at }}</td>
                                                    <td style="text-align:center;">
                                                        <input name='id_usuario[]' value='{{ $parte->id_usuario }}'
                                                            type='hidden'>
                                                        <input name='status_at_usuarios[]' value='{{ $parte->status_at }}'
                                                            type='hidden' class='status_at_usuarios'>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <!-- User input fields will be added here dynamically -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Creado</label>
                                    {{ Form::text('created_at', $comite->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $comite->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $comite->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $comite->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
