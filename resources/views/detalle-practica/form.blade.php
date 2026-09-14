<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="javascript:window.history.back();" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Gestión de practicas por aprendiz</h6>
<div class="box box-info padding-2">

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Id Detalle Práctica</label>
                {{ Form::text('id_detalle_practica', $detallePractica->id_detalle_practica, ['class' => 'form-control' . ($errors->has('id_detalle_practica') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Id Práctica</label>
                @if (empty($detallePractica->id_practica))
                    {{ Form::select('id_practica', $idPractica, $idPractica, ['id' => 'id_practica', 'class' => 'form-control' . ($errors->has('id_practica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                    {!! $errors->first('id_practica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                @else
                    {{ Form::text('id_practica', $detallePractica->id_practica, ['class' => 'form-control', 'readonly' => true]) }}
                @endif
            </div>
        </div>
        {{-- usuario aprendiz --}}
        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Aprendiz</label>
                @if (empty($detallePractica->id_usuario))
                    <select id="id_usuario_select2" class="form-control" name="id_usuario"
                        data-default="{{ $detallePractica->id_usuario }}" style="width: 100%"></select>
                    {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                @else
                    {{ Form::text('id_usuario', $detallePractica->id_usuario, ['class' => 'form-control', 'readonly' => true]) }}
                @endif
            </div>
        </div>


        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;" class="control-label">Instructor de
                    Seguimiento</label>
                {{ Form::select('lideres[]', $instructores, $lideresActuales, ['id' => 'id_lider_select2', 'class' => 'form-control' . ($errors->has('lider') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar uno o varios instructores', 'multiple']) }}
                {!! $errors->first('lider', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('Concertación') }}
                {{ Form::input('date', 'fecha_concertacion', $detallePractica->fecha_concertacion, ['class' => 'form-control' . ($errors->has('fecha_concertacion') ? ' is-invalid' : ''), 'placeholder' => 'Fecha de concertación', 'readonly' => true]) }}
                {!! $errors->first('fecha_concertacion', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('fecha_primer_visita') }}
                {{ Form::input('date', 'fecha_primer_visita', $detallePractica->fecha_primer_visita, ['class' => 'form-control' . ($errors->has('fecha_primer_visita') ? ' is-invalid' : ''), 'placeholder' => 'Fecha primer visita', 'readonly' => true]) }}
                {!! $errors->first('fecha_primer_visita', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('fecha_visita_final') }}
                {{ Form::input('date', 'fecha_visita_final', $detallePractica->fecha_visita_final, ['class' => 'form-control' . ($errors->has('fecha_visita_final') ? ' is-invalid' : ''), 'placeholder' => 'Fecha visita final', 'readonly' => true]) }}
                {!! $errors->first('fecha_visita_final', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('nit_empresa') }}
                {{ Form::text('nit_empresa', $detallePractica->nit_empresa, ['class' => 'form-control' . ($errors->has('nit_empresa') ? ' is-invalid' : ''), 'placeholder' => 'Nit Empresa']) }}
                {!! $errors->first('nit_empresa', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('Nombre_empresa') }}
                {{ Form::text('nom_empresa', $detallePractica->nom_empresa, ['class' => 'form-control' . ($errors->has('nom_empresa') ? ' is-invalid' : ''), 'placeholder' => 'Nombre Empresa']) }}
                {!! $errors->first('nom_empresa', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('especialidad') }}
                {{ Form::text('especialidad', $detallePractica->especialidad, ['class' => 'form-control' . ($errors->has('especialidad') ? ' is-invalid' : ''), 'placeholder' => 'Especialidad']) }}
                {!! $errors->first('especialidad', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Alternativa De Etapa Productiva</label>
                {{ Form::select('id_tipo_practica', $idTipoPractica, $detallePractica->id_tipo_practica, ['class' => 'form-control' . ($errors->has('id_tipo_practica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_tipo_practica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('Fecha de inicio') }}
                {{ Form::input('date', 'finicio', $detallePractica->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => 'Finicio']) }}
                {!! $errors->first('finicio', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('Fecha de finalizacion') }}
                {{ Form::input('date', 'ffin', $detallePractica->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => 'Ffin']) }}
                {!! $errors->first('ffin', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('bitacora') }}
                {{ Form::input('date', 'bitacora', $detallePractica->bitacora, ['class' => 'form-control' . ($errors->has('bitacora') ? ' is-invalid' : ''), 'placeholder' => 'Bitacora', 'readonly' => true]) }}
                {!! $errors->first('bitacora', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('Correo Electronico') }}
                {{ Form::text('correo_electronico', $detallePractica->correo_electronico, ['class' => 'form-control' . ($errors->has('correo_electronico') ? ' is-invalid' : ''), 'placeholder' => 'Correo Electronico']) }}
                {!! $errors->first('correo_electronico', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('Telefono del Aprendiz') }}
                {{ Form::text('telefono', $detallePractica->telefono, ['class' => 'form-control' . ($errors->has('telefono') ? ' is-invalid' : ''), 'placeholder' => 'telefono']) }}
                {!! $errors->first('telefono', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Observación</label>
                {{ Form::text('observacion', $detallePractica->observacion, ['class' => 'form-control' . ($errors->has('observacion') ? ' is-invalid' : ''), 'placeholder' => 'Observacion']) }}
                {!! $errors->first('observacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>

        <div class="card-header bg-success mb-4">
            <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Creado</label>
                {{ Form::text('created_at', $detallePractica->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                {{ Form::text('updated_at', $detallePractica->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                {{ Form::text('usermod_at', $detallePractica->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Estado</label>
                {{ Form::text('status_at', $detallePractica->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // Initialize Select2 para los lideres de seguimiento
            // Solo se muestran los instructores asignados como lideres de la ficha (practica_lideres)
            $('#id_lider_select2').select2({
                placeholder: 'Seleccionar uno o varios instructores',
                ajax: {
                    url: '{{ url('get/detalle-practicas/lideres') }}',
                    dataType: 'json',
                    delay: 250,

                    data: function(params) {
                        return {
                            q: params.term, // Send the search query as 'q' parameter to the server
                            id_practica: $('#id_practica').val() // Send the selected practice id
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

            // Initialize Select2
            $('#id_usuario_select2').select2({
                placeholder: 'Buscar un usuario por cédula o nombre',
                ajax: {
                    url: '{{ url('get/detalle-practicas/aprendices') }}',
                    dataType: 'json',
                    delay: 250,

                    data: function(params) {
                        return {
                            q: params.term, // Send the search query as 'q' parameter to the server
                            id_practica: $('#id_practica').val() // Send the selected practice id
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

            // Cuando cambie la practica, limpiar el aprendiz y los lideres seleccionados
            $('#id_practica').on('change', function() {
                $('#id_usuario_select2').val(null).trigger('change');
                $('#id_lider_select2').val(null).trigger('change');
            });

            var defaultValue = $('#id_usuario_select2').data('default');
            if (defaultValue) {
                // Fetch the text for the default value from the server
                $.ajax({
                    url: '{{ url('get/grupos/usuarios/id') }}',
                    dataType: 'json',
                    data: {
                        id: defaultValue
                    },
                    success: function(data) {
                        if (data && data.text) {
                            var option = new Option(data.text, data.id, true, true);
                            $('#id_usuario_select2').append(option).trigger('change');
                        }
                    }
                });
            }
        });
    </script>
</div>
