<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('motivocitaciones.index') }}" class="btn btn-circle btn-success float-right mr-2"
        data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Solicitud de Comité</h6>
<hr>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Id</label>
            {{ Form::text('id_motivo_citacion', $motivocitacione->id_motivo_citacion, ['class' => 'form-control' . ($errors->has('id_motivo_citacion') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">¿Es Falta?</label>
            <hr style="border: 0; border-top: 2px solid black; margin: 0; padding: 0;">
            <div class="form-check text-center">
                <label class="custom-control custom-radio">
                    <input id="es_falta" name="es_falta" type="radio" value="S"
                        {{ old('es_falta') === 'S' || $motivocitacione->es_falta === 'S' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">Si es falta</span>
                </label>
                <label class="custom-control custom-radio">
                    <input id="es_falta" name="es_falta" type="radio" value="N"
                        {{ old('es_falta') === 'N' || $motivocitacione->es_falta === 'N' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">No, es un reconocimiento</span>
                </label>
                {!! $errors->first('es_falta', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Instructor Solicitante</label>
            {{ Form::select('solicitante', $solicitantes, $motivocitacione->solicitante, ['class' => 'form-control' . ($errors->has('solicitante') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('solicitante', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Prioridad</label>
            <hr style="border: 0; border-top: 2px solid black; margin: 0; padding: 0;">
            <div class="form-check text-center">
                <label class="custom-control custom-radio">
                    <input id="prioridad" name="prioridad" type="radio" value="U"
                        {{ old('prioridad') === 'U' || $motivocitacione->prioridad === 'U' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">Urgente</span>
                </label>
                <label class="custom-control custom-radio">
                    <input id="prioridad" name="prioridad" type="radio" value="M"
                        {{ old('prioridad') === 'M' || $motivocitacione->prioridad === 'M' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">Mediana</span>
                </label>
                {!! $errors->first('prioridad', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Aprendiz Vinculado</label>
            <select id="id_usuario_select2" class="form-control" name="id_usuario"
                data-default="{{ $motivocitacione->id_usuario }}" style="width: 100%"></select>
            {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3">Justificación</label>
            <div class="col-md-12">
                {{ Form::textarea('justificacion', $motivocitacione->justificacion, ['class' => 'form-control' . ($errors->has('justificacion') ? ' is-invalid' : ''), 'placeholder' => 'Relacione a continuación los motivos o acciones por las cuales solicita el comité', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('justificacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>

    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>

    <div class="col-md-6">
        <div class="form-group">
            <label>Creado</label>
            {{ Form::text('created_at', $motivocitacione->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Actualizado</label>
            {{ Form::text('updated_at', $motivocitacione->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Modificado</label>
            {{ Form::text('usermod_at', $motivocitacione->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            {{ Form::text('status_at', $motivocitacione->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#id_usuario_select2').select2({
                placeholder: 'Buscar un usuario por cédula o nombre',
                ajax: {
                    url: '{{ url('get/grupos/usuarios') }}',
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
