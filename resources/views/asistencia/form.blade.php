<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <button type="button" id="qr_button" class="btn btn-circle btn-success float-right mr-2" data-toggle="modal"
        data-target="#exampleModal" data-whatever="@mdo" title="Escanear código QR"><i class="fa fa-qrcode"></i></button>
    <a href="{{ route('asistencias.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel1">Lector de código QR</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <center><video id="preview"></video></center>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="note_modal" tabindex="-1" role="dialog" aria-labelledby="note_modal1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="note_modal1">Registrar Nota de Asistencia</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="control-label">Describa aqui su anotación</label>
                        {{ Form::textarea('md_nota', '', ['id' => 'nota_md', 'class' => 'form-control', 'placeholder' => '']) }}
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-info" id="save_note">Guardar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="note_modal" tabindex="-1" role="dialog" aria-labelledby="note_modal1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="note_modal2">Registrar Nota de Asistencia</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="control-label">Ingrese los campos solicitados en el formulario</label>
                        {{ Form::textarea('md_nota', '', ['id' => 'nota_md', 'class' => 'form-control', 'placeholder' => '']) }}
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-info" id="save_note">Guardar</button>
            </div>
        </div>
    </div>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Registro de asistencia a los programas académicos</h6>

<div class="row">

    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Registro</label>
            {{ Form::text('id_asistencia', $asistencia->id_asistencia, ['id' => 'id_asistencia', 'class' => 'form-control' . ($errors->has('id_asistencia') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Ficha</label>
            {{ Form::text('id_ficha_academica', $asistencia->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Instructor</label>
            {{ Form::select('instructor', $instructores, null, ['class' => 'form-control' . ($errors->has('instructor') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar instructor']) }}
            {!! $errors->first('instructor', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Fecha</label>
            {{ Form::date('fecha', $asistencia->fecha, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy']) }}
            {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Ambiente</label>
            {{ Form::text('ambiente', $asistencia->ambiente, ['id' => 'id_ambiente', 'class' => 'form-control' . ($errors->has('ambiente') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="control-label">Hora Inicio</label>
            {{ Form::text('hinicio', $asistencia->hinicio, ['class' => 'form-control' . ($errors->has('hinicio') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('hinicio', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="control-label">Hora Fin</label>
            {{ Form::text('hfin', $asistencia->hfin, ['class' => 'form-control' . ($errors->has('hfin') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('hfin', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    {{-- </div> --}}

    <!--/title table-->
    <hr>
    <h4 class="card-title"><b>PERSONAL ASISTENTE</b></h4>
    <div class="table-responsive">
        <div class="demo-checkbox">
            <table class="table color-table success-table">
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
                        <th>Ruta deserción</th>
                        <th>Nota</th>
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
                            $nota = 'md_nota_' . $data->id_usuario;
                            $cheched_p = ' disabled ';
                            $cheched_r = ' disabled ';
                            $cheched_e = ' disabled ';
                            $cheched_n = ' disabled ';
                            $cheched_f = ' disabled ';
                            if ($data->participo == '1') {
                                $cheched_p = ' checked ';
                            }
                            if ($data->retardo == '1') {
                                $cheched_r = ' checked ';
                            }
                            if ($data->excusa == '1') {
                                $cheched_e = ' checked ';
                            }
                            if ($data->fuga == '1') {
                                $cheched_n = ' checked ';
                            }
                            if ($data->falto == '1') {
                                $cheched_f = ' checked ';
                            }
                            
                            if (empty($data->participo) && empty($data->retardo) && empty($data->excusa) && empty($data->fuga) && empty($data->falto)) {
                                $cheched_p = '';
                                $cheched_r = '';
                                $cheched_e = '';
                                $cheched_n = '';
                                $cheched_f = '';
                            }
                        @endphp
                        <tr>
                            <td>{{ $data->rol_name }}</td>
                            <td>{{ $data->id_usuario }}</td>
                            <td>{{ $data->user_name }} {{ $data->user_apel }} </td>
                            <td><input type="checkbox" id="{{ $chk_p }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'p');" class="chk-col-teal"
                                    {{ $cheched_p }} /><label for="{{ $chk_p }}"></td>
                            <td><input type="checkbox" id="{{ $chk_r }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'r');" class="chk-col-light-blue"
                                    {{ $cheched_r }} /><label for="{{ $chk_r }}"></td>
                            <td><input type="checkbox" id="{{ $chk_e }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'e');" class="chk-col-orange"
                                    {{ $cheched_e }} /><label for="{{ $chk_e }}"></label></td>
                            <td><input type="checkbox" id="{{ $chk_n }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'n');" class="chk-col-orange"
                                    {{ $cheched_n }} /><label for="{{ $chk_n }}"></label></td>
                            <td><input type="checkbox" id="{{ $chk_f }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'f');" class="chk-col-red"
                                    {{ $cheched_f }} /><label for="{{ $chk_f }}"></label></td>


                            <style>
                                .custom-button {
                                    width: 150px;
                                }
                            </style>


                            <td><button type="button" id="qr_button" class="btn btn-success custom-button"
                                    data-toggle="modal" data-target="#note_modal" data-whatever="@mdo"
                                    onclick="openModalNote({{ $data->id_usuario }});">Seguimiento</button></td>

                            <td><button type="button" id="qr_button" class="btn btn-success custom-button"
                                    data-toggle="modal" data-target="#note_modal" data-whatever="@mdo"
                                    onclick="openModalNote({{ $data->id_usuario }});">Observación</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!--/title table-->
    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>
    {{-- <div class="row"> --}}
    <div class="col-md-6">
        <div class="form-group">
            <label>Creado</label>
            {{ Form::text('created_at', $asistencia->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Actualizado</label>
            {{ Form::text('updated_at', $asistencia->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    {{-- </div> --}}
    <!--/row-->
    {{-- <div class="row"> --}}
    <div class="col-md-6">
        <div class="form-group">
            <label>Modificado</label>
            {{ Form::text('usermod_at', $asistencia->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            {{ Form::text('status_at', $asistencia->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    {{-- </div> --}}

    {{-- <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#instructor_select2').select2({
                placeholder: 'Buscar un usuario por cédula o nombre',
                ajax: {
                    url: '{{ url('get/asistencias/instructores') }}',
                    dataType: 'json',
                    delay: 250,

                    data: function(params) {
                        return {
                            q: params.term // Send the search query as 'q' parameter to the server
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                }

            });

            var defaultValue = $('#instructor_select2').data('default');
            if (defaultValue) {
                // Fetch the text for the default value from the server
                $.ajax({
                    url: '{{ url('get/asistencias/instructores/id') }}',
                    dataType: 'json',
                    data: {
                        id: defaultValue
                    },
                    success: function(data) {
                        if (data && data.text) {
                            var option = new Option(data.text, data.id, true, true);
                            $('#instructor_select2').append(option).trigger('change');
                        }
                    }
                });
            }
        });
    </script> --}}
</div>
