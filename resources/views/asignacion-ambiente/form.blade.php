<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('asignacion_ambientes.index') }}" class="btn btn-circle btn-success float-right mr-2"
        data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Asignación de Ambientes</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Código de Asignación</label>
            {{ Form::text('id_asignacion_ambiente', $asignacion_ambientes->id_asignacion_ambiente, ['class' => 'form-control' . ($errors->has('id_asignacion_ambiente') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Solicitante</label>
            {{ Form::select('solicitante', $usuarios, $asignacion_ambientes->solicitante, ['class' => 'form-control' . ($errors->has('solicitante') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Usuario']) }}
            {!! $errors->first('solicitante', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Rango de fecha</label>
            {{ Form::text('fecha', $asignacion_ambientes->fecha, ['class' => 'form-control input-daterange-datepicker' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label" id="horaI">Hora de ingreso</label>
            <div class="input-group clockpicker " data-placement="bottom" data-align="top" data-autoclose="true">
                {{ Form::text('horaI', $asignacion_ambientes->horaI, [
                    'class' => 'form-control' . ($errors->has('horaI') ? ' is-invalid' : ''),
                    'placeholder' => 'HH:MM',
                    'data-rule' => 'formatoHora',
                ]) }}
                <span class="input-group-addon"> <span class="fa fa-clock-o"></span> </span>
            </div>
            @if ($errors->has('horaI'))
                <span id="horaI-error"
                    class="invalid-feedback">{{ $errors->first('horaI', 'El campo es requerido y el formato de hora utilizado debe ser HH:MM') }}</span>
            @endif
        </div>
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label" id="horaS">Hora de salida</label>
            <div class="input-group clockpicker " data-placement="bottom" data-align="top" data-autoclose="true">
                {{ Form::text('horaS', $asignacion_ambientes->horaS, [
                    'class' => 'form-control' . ($errors->has('horaS') ? ' is-invalid' : ''),
                    'placeholder' => 'HH:MM',
                    'data-rule' => 'formatoHora',
                ]) }}
                <span class="input-group-addon"> <span class="fa fa-clock-o"></span> </span>
            </div>
            @if ($errors->has('horaS'))
                <span id="horaS-error"
                    class="invalid-feedback">{{ $errors->first('horaS', 'El formato de hora utilizado debe ser HH:MM') }}</span>
            @endif
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Dias</label>  
                <div class="demo-checkbox">
                    <input type="checkbox" id="dia_checkbox_1" name="dia_checkbox_1" value="Mon"/><label for="dia_checkbox_1">Lunes</label>
                    <input type="checkbox" id="dia_checkbox_2" name="dia_checkbox_2" value="Tue"/><label for="dia_checkbox_2">Martes</label>
                    <input type="checkbox" id="dia_checkbox_3" name="dia_checkbox_3" value="Wed" /><label for="dia_checkbox_3">Miercoles</label>
                    <input type="checkbox" id="dia_checkbox_4" name="dia_checkbox_4" value="Thu" /><label for="dia_checkbox_4">Jueves</label>
                    <input type="checkbox" id="dia_checkbox_5" name="dia_checkbox_5" value="Fri" /><label for="dia_checkbox_5">Viernes</label>
                    <input type="checkbox" id="dia_checkbox_6" name="dia_checkbox_6" value="Sat" /><label for="dia_checkbox_6">Sabado</label>
                </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Ambiente</label>
            {{ Form::select('id_ambiente', $ambientes, $asignacion_ambientes->id_ambiente, ['class' => 'form-control' . ($errors->has('id_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Ambiente']) }}
            {!! $errors->first('id_ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
        <br><br>
        <div class="form-group">
            <label class="control-label" style="font-weight: bold; color: #979b9b;">¿Acepta el inventario?</label>
            <hr style="border: 0; border-top: 2px solid rgb(229, 235, 239); margin: 0; padding: 0;">
            <div class="form-check text-center">
                <label class="custom-control custom-radio">
                    <input id="aceptado" name="aceptado" type="radio" value="S"
                        {{ old('aceptado') === 'S' || $asignacion_ambientes->aceptado === 'S' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">Si, acepto a conformidad</span>
                </label>
                <label class="custom-control custom-radio">
                    <input id="aceptado" name="aceptado" type="radio" value="N"
                        {{ old('aceptado') === 'N' || $asignacion_ambientes->aceptado === 'N' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">No acepto</span>
                </label>
                {!! $errors->first('aceptado', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <div class="col-md-12">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Observaciones generales en la asignación</label>
                {{ Form::textarea('observacion', $asignacion_ambientes->observacion, ['class' => 'form-control' . ($errors->has('observacion') ? ' is-invalid' : ''), 'placeholder' => 'Registre aqui novedades generales en la asingación del ambiente', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('observacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    
    @if (count($inventariosCant) != 0)
        <hr>
        <div class="card-header bg-success">
            <h4 class="m-b-0 text-white">INVENTARIO DEL AMBIENTE POR CANTIDADES</h4>
        </div>
        <hr>
        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
            <table id="example2" class="display nowrap table-hover table table-striped table-sm" cellspacing="0"
                width="95%">
                <thead>
                    <tr class="header-row">
                        <th style="text-align:center;"></th>
                        <th><b>Nombre</b></th>
                        <th><b>Cantidad</b></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inventariosCant as $inventario)
                        <tr>
                            <td style="text-align:center;">{{ $inventario->id_numero_placa }}</td>
                            <td>{{ $inventario->nombre }}</td>
                            <td>{{ $inventario->cantidad }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

@if (count($inventarios) != 0)
        <div>
            <h4></h4>
        </div>
        <hr>
        <div class="card-header bg-success">
            <h4 class="m-b-0 text-white">INVENTARIO DEL AMBIENTE DETALLADO</h4>
        </div>
        <hr>
    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
        <table id="example2" class="display nowrap table-hover table table-striped table-sm" cellspacing="0" width="95%">
            <thead>
                <tr class="header-row">
                    <th style="text-align:center;"><b>Número de placa</b></th>
                    <th><b>Nombre</b></th>
                    <th style="text-align:center;"><b>Acciones</b></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventarios as $inventario)
                    <tr>
                        <td style="text-align:center;">{{ $inventario->id_numero_placa }}</td>
                        <td>{{ $inventario->nombre }}</td>
                        <td>
                        <a href="{{ route('detalle_asignacion_ambientes.create', ['id_asignacion_ambiente' => $asignacion_ambientes->id_asignacion_ambiente, 'id_numero_placa'=>$inventario->id_numero_placa]) }}" class="btn btn-primary">Novedad</a>
                        </td>
                    </tr>
                @endforeach    
            </tbody>   
        </table>
    </div>
@endif


    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>

    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Creado</label>
            {{ Form::text('created_at', $asignacion_ambientes->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $asignacion_ambientes->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $asignacion_ambientes->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $asignacion_ambientes->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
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
</div>
