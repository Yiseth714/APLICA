@if ($message = Session::get('success'))
    <div class="alert alert-success" id="success-message">
        <p>{{ $message }}</p>
    </div>
@endif
<script>
    setTimeout(function() {
        document.querySelectorAll('.alert.alert-success').forEach(function(element) {
            element.style.display = 'none';
        });
    }, 5000);
</script>

@if ($message = Session::get('danger'))
    <div class="alert alert-danger" id="danger-message">
        <p>{{ $message }}</p>
    </div>
@endif
<script>
    setTimeout(function() {
        document.querySelectorAll('.alert.alert-danger').forEach(function(element) {
            element.style.display = 'none';
        });
    }, 5000);
</script>

<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <button type="button" id="qr_button" class="btn btn-circle btn-success float-right mr-2" data-toggle="modal"
        data-target="#exampleModal" data-whatever="@mdo" title="Escanear código QR"><i
            class="fa fa-qrcode"></i></button>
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
                <h4 class="modal-title" id="note_modal">Registrar Nota de Asistencia</h4>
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
                <button type="button" class="btn btn-info" id="save_note">Guardar</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Registro de asistencia a los programas académicos</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Registro</label>
            {{ Form::text('id_asistencia', $asistencia->id_asistencia, ['id' => 'id_asistencia', 'class' => 'form-control' . ($errors->has('id_asistencia') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    {{-- <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Ficha Académica</label>
            {{ Form::select('id_ficha_academica', $fichas_academicas, $asistencia->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div> --}}
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Ficha Académica</label>
            <select id="id_ficha_academica_select2" class="form-control" name="id_ficha_academica" style="width: 100%">
                @foreach ($fichasacademicasList as $ficha)
                    <option value="{{ $ficha->id_ficha_academica }}"
                        {{ $ficha->id_ficha_academica == $asistencia->id_ficha_academica ? 'selected' : '' }}>
                        {{ $ficha->id_ficha_academica }} - {{ $ficha->descripcion }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Instructor</label>
            {{ Form::select('instructor', $instructores, $asistencia->instructor, ['class' => 'form-control' . ($errors->has('instructor') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar instructor']) }}
            {!! $errors->first('instructor', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Fecha de la asistencia</label>
            {{ Form::date('fecha', $asistencia->fecha, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy']) }}
            {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Ambiente</label>
            {{ Form::select('id_ambiente', $ambientes, $asistencia->id_ambiente, ['class' => 'form-control' . ($errors->has('id_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Ambiente']) }}
            {!! $errors->first('id_ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label" id="hinicio">Hora Inicio</label>
            <div class="input-group clockpicker " data-placement="bottom" data-align="top" data-autoclose="true">
                {{ Form::text('hinicio', $asistencia->hinicio, [
                    'class' => 'form-control' . ($errors->has('hinicio') ? ' is-invalid' : ''),
                    'placeholder' => 'HH:MM',
                    'data-rule' => 'formatoHinicio',
                ]) }}
                <span class="input-group-addon"> <span class="fa fa-clock-o"></span> </span>
            </div>
            @if ($errors->has('hinicio'))
                <span id="hinicio-error"
                class="invalid-feedback">{{ $errors->first('hinicio', 'El campo es requerido y el formato de hora utilizado debe ser HH:MM') }}</span>
            @endif
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label" id="hfin">Hora Fin</label>
            <div class="input-group clockpicker " data-placement="bottom" data-align="top" data-autoclose="true">
                {{ Form::text('hfin', $asistencia->hfin, [
                    'class' => 'form-control' . ($errors->has('hfin') ? ' is-invalid' : ''),
                    'placeholder' => 'HH:MM',
                    'data-rule' => 'formatohfin',
                ]) }}
                <span class="input-group-addon"> <span class="fa fa-clock-o"></span> </span>
            </div>
            @if ($errors->has('hfin'))
                <span id="hfin-error"
                class="invalid-feedback">{{ $errors->first('hfin', 'El campo es requerido y el formato de hora utilizado debe ser HH:MM') }}</span>
            @endif
        </div>
    </div>
</div>

<h4 class="card-title"><br><b>PERSONAL ASISTENTE - En lista {{ count($data_group); }} aprendíces</b></h4>
<img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_amarillo.png') }}">&nbsp;&nbsp;<label style="font-weight: bold;" class="control-label"> Con 3 o más faltas último trimestre. </label>&nbsp;&nbsp;
<img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_verde.png') }}">&nbsp;&nbsp;<label style="font-weight: bold;" class="control-label"> Con observación. </label>&nbsp;&nbsp;
<img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_rojo.png') }}">&nbsp;&nbsp;<label style="font-weight: bold;" class="control-label"> Con ruta de deserción activada. </label>&nbsp;&nbsp;
<div class="row">
    <div class="table-responsive">
        <div class="demo-checkbox">
            <table id="example2"
                class="display nowrap table-hover table-striped table-bordered table color-table info-table"
                cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th><b>Asistente</b></th>
                        <th style="text-align:left;"><b>Asistió</b></th>
                        <th style="text-align:left;"><b>Retardo</b></th>
                        <th style="text-align:left;"><b>Excusa</b></th>
                        <th style="text-align:left;"><b>Fuga</b></th>
                        <th style="text-align:left;"><b>No Asistió</b></th>
                        <th style="text-align:center;"><b>Observación</b></th>
                        <th style="text-align:center;"><b>Deserción</b></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data_group as $data)
                        @php
                            $obs = 0;
                            $des = 0;
                            $fal = 0;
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

                        @foreach ($data_groupFal as $dataFal)
                            @php
                                if( ($data->id_usuario == $dataFal->id_usuario) && ($dataFal->cant > 2) ) $fal = 1;
                            @endphp
                        @endforeach
                        @foreach ($data_groupObs as $dataObs)
                            @php
                                if( $data->id_usuario == $dataObs->id_usuario) $obs = 1;
                            @endphp
                        @endforeach
                        @foreach ($data_groupDes as $dataDes)
                            @php
                                if( $data->id_usuario == $dataDes->id_usuario) $des = 1;
                            @endphp
                        @endforeach
                        <tr>
                            <td>{{ $data->id_usuario }} {{ $data->user_name }} {{ $data->user_apel }} 
                            <br>
                            @php
                                if( ($fal == 1 ) && ($obs == 1 ) && ($des == 1 ) ){
                            @endphp
                                <img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_amarillo.png') }}">    
                                <img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_verde.png') }}">
                                <img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_rojo.png') }}">
                            @php
                                }elseif( ($fal == 1 ) && ($obs == 1 ) && ($des == 0 ) ){
                            @endphp
                                <img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_amarillo.png') }}"> 
                                <img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_verde.png') }}">
                                <img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_gris.png') }}">
                            @php
                                }elseif( ($fal == 1 ) && ($obs == 0 ) && ($des == 0 ) ){
                            @endphp
                                <img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_amarillo.png') }}"> 
                                <img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_gris.png') }}">
                                <img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_gris.png') }}">
                            @php
                                 }elseif( ($fal == 0 ) && ($obs == 1 ) && ($des == 1 ) ){
                            @endphp
                                <img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_gris.png') }}"> 
                                <img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_verde.png') }}">
                                <img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_rojo.png') }}">
                            @php
                                }elseif( ($fal == 0 ) && ($obs == 0 ) && ($des == 1 ) ){
                            @endphp
                                <img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_gris.png') }}"> 
                                <img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_gris.png') }}">
                                <img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_rojo.png') }}">
                            @php
                                }elseif( ($fal == 1 ) && ($obs == 0 ) && ($des == 1 ) ){
                            @endphp
                                <img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_amarillo.png') }}"> 
                                <img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_gris.png') }}">
                                <img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_rojo.png') }}">
                            @php
                                }elseif( ($fal == 0 ) && ($obs == 1 ) && ($des == 0 ) ){
                            @endphp
                                <img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_gris.png') }}"> 
                                <img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_verde.png') }}">
                                <img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_gris.png') }}">
                            @php
                                }else{
                            @endphp
                                <img name="b_alert1" id="b_alert1" src="{{ asset('assets/images/icon/b_gris.png') }}">
                                <img name="b_alert2" id="b_alert2" src="{{ asset('assets/images/icon/b_gris.png') }}">
                                <img name="b_alert3" id="b_alert3" src="{{ asset('assets/images/icon/b_gris.png') }}">
                            @php
                                }
                            @endphp
                            </td>
                            <td style="text-align:center;"><input type="checkbox" id="{{ $chk_p }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'p');" class="chk-col-teal"
                                    {{ $cheched_p }} /><label for="{{ $chk_p }}"></label></td>
                            <td style="text-align:center;"><input type="checkbox" id="{{ $chk_r }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'r');" class="chk-col-light-blue"
                                    {{ $cheched_r }} /><label for="{{ $chk_r }}"></label></td>
                            <td style="text-align:center;"><input type="checkbox" id="{{ $chk_e }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'e');" class="chk-col-orange"
                                    {{ $cheched_e }} /><label for="{{ $chk_e }}"></label></td>
                            <td style="text-align:center;"><input type="checkbox" id="{{ $chk_n }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'n');" class="chk-col-orange"
                                    {{ $cheched_n }} /><label for="{{ $chk_n }}"></label></td>
                            <td style="text-align:center;"><input type="checkbox" id="{{ $chk_f }}"
                                    onclick="validarCheck({{ $data->id_usuario }}, 'f');" class="chk-col-red"
                                    {{ $cheched_f }} /><label for="{{ $chk_f }}"></label></td>
                            <td style="text-align:center;"><button type="button" id="qr_button"
                                    class="btn btn-success custom-button" data-toggle="modal"
                                    data-target="#note_modal" data-whatever="@mdo"
                                    onclick="openModalNote({{ $data->id_usuario }});">Editar</button></td>
                            <td style="text-align:center;"><a
                                    href="{{ route('deserciones.create', ['id_usuario' => $data->id_usuario, 'id_asistencia' => $asistencia->id_asistencia]) }}"
                                    class="btn btn-danger custom-button">Editar</a></td>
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
            {{ Form::text('created_at', $asistencia->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $asistencia->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $asistencia->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $asistencia->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Plugins for this page -->
    <!-- ============================================================== -->
    <!-- Plugin JavaScript -->
    <script src="{{ asset('assets/plugins/moment/moment.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('assets/plugins/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <!-- Color Picker Plugin JavaScript -->
    <script src="{{ asset('assets/plugins/jquery-asColorPicker-master/libs/jquery-asColor.js') }}"></script>
    <script src="{{ asset('assets/plugins/jquery-asColorPicker-master/libs/jquery-asGradient.js') }}"></script>
    <script src="{{ asset('assets/plugins/jquery-asColorPicker-master/dist/jquery-asColorPicker.min.js') }}"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('assets/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('assets/plugins/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script>
    // MAterial Date picker    
    $('#mdate').bootstrapMaterialDatePicker({ weekStart: 0, time: false });
    $('#timepicker').bootstrapMaterialDatePicker({ format: 'HH:mm', time: true, date: false });
    $('#date-format').bootstrapMaterialDatePicker({ format: 'dddd DD MMMM YYYY - HH:mm' });

    $('#min-date').bootstrapMaterialDatePicker({ format: 'DD/MM/YYYY HH:mm', minDate: new Date() });
    // Clock pickers
    $('#single-input').clockpicker({
        placement: 'bottom',
        align: 'left',
        autoclose: true,
        'default': 'now'
    });
    $('.clockpicker').clockpicker({
        donetext: 'Done',
    }).find('input').change(function() {
        console.log(this.value);
    });
    $('#check-minutes').click(function(e) {
        // Have to stop propagation here
        e.stopPropagation();
        input.clockpicker('show').clockpicker('toggleView', 'minutes');
    });
    if (/mobile/i.test(navigator.userAgent)) {
        $('input').prop('readOnly', true);
    }
    // Colorpicker
    $(".colorpicker").asColorPicker();
    $(".complex-colorpicker").asColorPicker({
        mode: 'complex'
    });
    $(".gradient-colorpicker").asColorPicker({
        mode: 'gradient'
    });
    // Date Picker
    jQuery('.mydatepicker, #datepicker').datepicker();
    jQuery('#datepicker-autoclose').datepicker({
        autoclose: true,
        todayHighlight: true
    });
    jQuery('#date-range').datepicker({
        toggleActive: true
    });
    jQuery('#datepicker-inline').datepicker({
        todayHighlight: true
    });
    // Daterange picker
    $('.input-daterange-datepicker').daterangepicker({
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-danger',
        cancelClass: 'btn-inverse'
    });
    $('.input-daterange-timepicker').daterangepicker({
        timePicker: true,
        format: 'DD/MM/YYYY h:mm A',
        timePickerIncrement: 30,
        timePicker12Hour: true,
        timePickerSeconds: false,
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-danger',
        cancelClass: 'btn-inverse'
    });
    $('.input-limit-datepicker').daterangepicker({
        format: 'DD/MM/YYYY',
        minDate: '01/01/2024',
        maxDate: '31/12/2099',
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-success',
        cancelClass: 'btn-inverse',
        dateLimit: {
            days: 6
        }
    });
    </script>

    <script>
        // Espera a que el documento esté listo
        document.addEventListener('DOMContentLoaded', function() {
            // Obtén todos los botones de seguimiento
            var seguimientoButtons = document.querySelectorAll('.seguimiento-button');

            // Agrega un evento de clic a cada botón de seguimiento
            seguimientoButtons.forEach(function(button) {
                button.addEventListener('click', function(event) {
                    event.preventDefault(); // Evita el comportamiento predeterminado del enlace

                    // Obtén el id_usuario del botón de seguimiento
                    var idUsuario = button.getAttribute('data-usuario');

                    // Asigna el id_usuario al campo correspondiente en el formulario de deserción
                    document.getElementById('id_usuario').value = idUsuario;

                    // Abre el formulario de creación de deserción
                    window.location.href = button.getAttribute('href');
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#id_ficha_academica_select2').select2({
                placeholder: 'Buscar una ficha por código o nombre',
                ajax: {
                    url: '{{ url('get/asistencias/fichas') }}',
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

            var defaultValue = $('#id_ficha_academica_select2').data('default');
            if (defaultValue) {
                // Fetch the text for the default value from the server
                $.ajax({
                    url: '{{ url('get/asistencias/fichas/id') }}',
                    dataType: 'json',
                    data: {
                        id: defaultValue
                    },
                    success: function(data) {
                        if (data && data.text) {
                            var option = new Option(data.text, data.id, true, true);
                            $('#id_ficha_academica_select2').append(option).trigger('change');
                        }
                    }
                });
            }
        });
    </script>

    <script>
        $(document).ready(function() {
                    // Configurar regla de validación personalizada
                    $.validator.addMethod("formatoHora", function(value, element) {
                        var regex = /^(0?[1-9]|1[0-9]|2[0-3]):[0-5][0-9]$/
                        ';
                        return regex.test(value);
                    }, "El formato de hora es inválido. Debe ser en formato HH:MM (por ejemplo, 12:34).");

                    // Configurar validación en el formulario
                    $("#tuFormularioID").validate({
                            rules: {
                                hinicio: {
                                    hfin: {
                                        formatoHinicio: true
                                        formatoHfin: true
                                    }
                                }
                            });
                    });
    </script>
</div>
