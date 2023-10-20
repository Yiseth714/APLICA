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
                <li class="breadcrumb-item active"><strong>Solicitud</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    @includeif('partials.errors')
    <form method="POST" action="{{ route('motivocitaciones.update', $motivocitacione->id_motivo_citacion) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('motivocitaciones.index') }}"
                                class="btn btn-circle btn-success float-right mr-2" data-placement="left"
                                title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE SOLICITUD DE COMITÉS</b></h4>
                        <h6 class="card-subtitle">Información de la solicitud del comité</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Id</label>
                                    {{ Form::text('id_motivo_citacion', $motivocitacione->id_motivo_citacion, ['class' => 'form-control' . ($errors->has('id_motivo_citacion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">¿Es Falta?</label>
                                    {{ Form::text('es_falta', $motivocitacione->es_falta === 'S' ? 'Si lo es' : 'No, es un reconocimeito', ['class' => 'form-control' . ($errors->has('es_falta') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Instructor Solicitante</label>
                                    {{ Form::text('solicitante', $motivocitacione->solicitante . ' - ' . $motivocitacione->solicitanteUsuario->nombre . ' ' . $motivocitacione->solicitanteUsuario->apellido, ['class' => 'form-control' . ($errors->has('solicitante') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Prioridad</label>
                                    {{ Form::text('prioridad', $motivocitacione->prioridad === 'A' ? 'Alta' : 'Baja', ['class' => 'form-control' . ($errors->has('prioridad') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Aprendiz Vinculado</label>
                                    {{ Form::text('id_usuario', $motivocitacione->id_usuario . ' - ' . $motivocitacione->usuarios->nombre . ' ' . $motivocitacione->usuarios->apellido, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), $errors->has('id_usuario') ? ' is-invalid' : '', 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3" style="font-weight: bold; color: #979b9b;">Justificación</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('justificacion', $motivocitacione->justificacion, ['class' => 'form-control' . ($errors->has('justificacion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled', 'style' => 'width:100%; height:100px;']) }}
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
                                                        <input name='id_datos_usuario[]' value='{{ $parte->id_usuario }}'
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
                                    {{ Form::text('created_at', $motivocitacione->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $motivocitacione->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $motivocitacione->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $motivocitacione->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
