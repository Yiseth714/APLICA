@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Asistencia</strong></li>
                <li class="breadcrumb-item active"><strong>Asistencia</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->

    @includeif('partials.errors')
    <form method="POST" action="{{ route('asistencias.update', $asistencia->id_asistencia) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
                                    class="fa fa-save"></i></button>
                            <a href="{{ route('asistencias.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>
                        <h4 class="card-title"><b>FORMULARIO DE ASISTENCIAS</b></h4>
                        <h6 class="card-subtitle">Registro de asistencia a los programas académicos</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Registro</label>
                                    {{ Form::text('id_asistencia', $asistencia->id_asistencia, ['class' => 'form-control' . ($errors->has('id_asistencia') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Ficha
                                        Académica</label>
                                    {{ Form::text(
                                        'id_ficha_academica',
                                        $asistencia->id_ficha_academica . ' - ' . $asistencia->fichaAcademicaAsistencia->descripcion,
                                        [
                                            'class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''),
                                            'placeholder' => '',
                                            'disabled',
                                        ],
                                    ) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label"
                                        style="font-weight: bold; color: #979b9b;">Instructor</label>
                                    {{ Form::text('instructor', $asistencia->instructor . ' - ' . ($asistencia->instructorUsuario?->nombre ?? '') . ' ' . ($asistencia->instructorUsuario?->apellido ?? ''), ['class' => 'form-control' . ($errors->has('instructor') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Fecha de la
                                        asistencia</label>
                                    {{ Form::date('fecha', $asistencia->fecha, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Ambiente</label>
                                    <input type="text" class="form-control"
                                        value="{{ $ambientes[$asistencia->id_ambiente] ?? '' }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Hora
                                        Inicio</label>
                                    {{ Form::text('hinicio', $asistencia->hinicio, ['class' => 'form-control' . ($errors->has('hinicio') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label" style="font-weight: bold; color: #979b9b;">Hora Fin</label>
                                    {{ Form::text('hfin', $asistencia->hfin, ['class' => 'form-control' . ($errors->has('hfin') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <h4 class="card-title"><b>PERSONAL ASISTENTE</b></h4>
                            <div class="table-responsive">
                                <div class="demo-checkbox">
                                    <table class="table color-table info-table">
                                        <thead>
                                            <tr>
                                                <th>Rol</th>
                                                <th>Id Usuario</th>
                                                <th>Asistente</th>
                                                <th>Asistío</th>
                                                <th>Retardo</th>
                                                <th>Excusa</th>
                                                <th>Fuga</th>
                                                <th>No Asistío</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data_group as $data)
                                                @php
                                                    $chk_p = 'md_checkbox_p_' . $data->id_usuario;
                                                    $chk_r = 'md_checkbox_r_' . $data->id_usuario;
                                                    $chk_e = 'md_checkbox_e_' . $data->id_usuario;
                                                    $chk_n = 'md_checkbox_n_' . $data->id_usuario;
                                                    $chk_f = 'md_checkbox_f_' . $data->id_usuario;

                                                    $cheched_p = ' disabled ';
                                                    $cheched_r = ' disabled ';
                                                    $cheched_e = ' disabled ';
                                                    $cheched_n = ' disabled ';
                                                    $cheched_f = ' disabled ';
                                                    if ($data->participo == '1') {
                                                        $cheched_p = ' checked disabled ';
                                                    }
                                                    if ($data->retardo == '1') {
                                                        $cheched_r = ' checked disabled ';
                                                    }
                                                    if ($data->excusa == '1') {
                                                        $cheched_e = ' checked disabled ';
                                                    }
                                                    if ($data->fuga == '1') {
                                                        $cheched_n = ' checked disabled ';
                                                    }
                                                    if ($data->falto == '1') {
                                                        $cheched_f = ' checked disabled ';
                                                    }

                                                @endphp
                                                <tr>
                                                    <td>{{ $data->rol_name }}</td>
                                                    <td>{{ $data->id_usuario }}</td>
                                                    <td>{{ $data->user_name }} {{ $data->user_apel }} </td>
                                                    <td><input type="checkbox" id="{{ $chk_p }}"
                                                            onclick="validarCheck({{ $data->id_usuario }}, 'p');"
                                                            class="chk-col-teal" {{ $cheched_p }} /><label
                                                            for="{{ $chk_p }}"></td>
                                                    <td><input type="checkbox" id="{{ $chk_r }}"
                                                            onclick="validarCheck({{ $data->id_usuario }}, 'r');"
                                                            class="chk-col-light-blue" {{ $cheched_r }} /><label
                                                            for="{{ $chk_r }}"></td>
                                                    <td><input type="checkbox" id="{{ $chk_e }}"
                                                            onclick="validarCheck({{ $data->id_usuario }}, 'e');"
                                                            class="chk-col-orange" {{ $cheched_e }} /><label
                                                            for="{{ $chk_e }}"></label></td>
                                                    <td><input type="checkbox" id="{{ $chk_n }}"
                                                            onclick="validarCheck({{ $data->id_usuario }}, 'e');"
                                                            class="chk-col-orange" {{ $cheched_n }} /><label
                                                            for="{{ $chk_n }}"></label></td>
                                                    <td><input type="checkbox" id="{{ $chk_f }}"
                                                            onclick="validarCheck({{ $data->id_usuario }}, 'f');"
                                                            class="chk-col-red" {{ $cheched_f }} /><label
                                                            for="{{ $chk_f }}"></label></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <br>
                        <div class="row">
                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Creado</label>
                                    {{ Form::text('created_at', $asistencia->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $asistencia->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $asistencia->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $asistencia->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
