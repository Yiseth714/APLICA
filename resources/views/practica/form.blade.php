<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('practicas.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<h4 class="card-title"><b>FORMULARIO PARA ASIGNAR UN GESTOR A UNA FICHA</b></h4>
<h6 class="card-subtitle">Asignación de Gestor y creacion de prácticas por ficha académica</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="id_ficha_academica" style="font-weight: bold; color: #979b9b;">Id</label>
            {{ Form::text('id_practica', $practica->id_practica, ['class' => 'form-control' . ($errors->has('id_practica') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    @if (empty($practica->id_ficha_academica))
        <div class="col-md-3">
            <div class="form-group">
                <label for="id_ficha_academica" style="font-weight: bold; color: #979b9b;">Ficha Académica</label>
                <input type="text" list="fichas-list" name="id_ficha_academica" id="id_ficha_academica"
                    class="form-control">
                <datalist id="fichas-list">
                    @foreach ($fichasAcademicas as $fichaAcademica)
                        <option value="{{ $fichaAcademica }}">
                    @endforeach
                </datalist>
            </div>
        </div>
    @else
        <div class="col-md-3">
            <div class="form-group">
                {{ Form::text('id_ficha_academica', $practica->id_ficha_academica, ['class' => 'form-control', 'readonly' => true, 'hidden' => true]) }}
            </div>
        </div>
    @endif
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Gestor de la ficha académica</label>
            {{ Form::select('responsable', $usuarios, $practica->responsable, ['class' => 'form-control' . ($errors->has('responsable') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('responsable', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Lider seguimiento</label>
            <select id="id_lider" class="form-control" name="lideres[]" multiple
                data-defaults='@json($lideresActuales)' style="width: 100%"></select>
            {!! $errors->first('lider', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Observaciones generales</label>
            {{ Form::textarea('observacion', $practica->observacion, ['class' => 'form-control' . ($errors->has('observacion') ? ' is-invalid' : ''), 'placeholder' => 'Describa aquí observaciones generales']) }}
            {!! $errors->first('observacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
    </div>


    <div class="card-header bg-success mb-4">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Creado</label>
            {{ Form::text('created_at', $practica->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualización</label>
            {{ Form::text('updated_at', $practica->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $practica->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $practica->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
</div>

<script>
        // INSTRUCTOR SOLICITANTE
        $(document).ready(function() {
            // Initialize Select2
            $('#id_lider').select2({
                placeholder: 'Buscar uno o varios usuarios por cédula o nombre',
                multiple: true,
                ajax: {
                    url: '{{ url('get/partes/usuarios') }}',
                    dataType: 'json',
                    delay: 250,

                    data: function(params) {
                        return {
                            q: params.term, // Send the search query as 'q' parameter to the server
                            id_rol: 3 // Filtrar por id_rol igual a 3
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

            var defaultLideres = $('#id_lider').data('defaults');
            if (defaultLideres && defaultLideres.length) {
                defaultLideres.forEach(function(idLider) {
                    // Fetch the text for each default value from the server
                    $.ajax({
                        url: '{{ url('get/partes/usuarios/id') }}',
                        dataType: 'json',
                        data: {
                            id: idLider
                        },
                        success: function(data) {
                            if (data && data.text) {
                                var option = new Option(data.text, data.id, true, true);
                                $('#id_lider').append(option).trigger('change');
                            }
                        }
                    });
                });
            }
        });
    </script>
