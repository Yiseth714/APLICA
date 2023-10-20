<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('motivocitaciones.index') }}" class="btn btn-circle btn-success float-right mr-2"
        data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Solicitud de Comité</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Id</label>
            {{ Form::text('id_motivo_citacion', $motivocitacione->id_motivo_citacion, ['class' => 'form-control' . ($errors->has('id_motivo_citacion') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label" style="font-weight: bold; color: #979b9b;">¿Es Falta?</label>
            <hr style="border: 0; border-top: 2px solid rgb(229, 235, 239); margin: 0; padding: 0;">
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
            <label style="font-weight: bold; color: #979b9b;">Instructor Solicitante</label>
            <select id="id_solicitantes" class="form-control" name="solicitante"
                data-default="{{ $motivocitacione->solicitante }}" style="width: 100%"></select>
            {!! $errors->first('solicitante', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label" style="font-weight: bold; color: #979b9b;">Prioridad</label>
            <hr style="border: 0; border-top: 2px solid rgb(229, 235, 239); margin: 0; padding: 0;">
            <div class="form-check text-center">
                <label class="custom-control custom-radio">
                    <input id="prioridad" name="prioridad" type="radio" value="A"
                        {{ old('prioridad') === 'A' || $motivocitacione->prioridad === 'A' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">Alta</span>
                </label>
                <label class="custom-control custom-radio">
                    <input id="prioridad" name="prioridad" type="radio" value="B"
                        {{ old('prioridad') === 'B' || $motivocitacione->prioridad === 'B' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">Baja</span>
                </label>
                {!! $errors->first('prioridad', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Aprendiz Vinculado</label>
            <select id="id_usuario_select2" class="form-control" name="id_usuario"
                data-default="{{ $motivocitacione->id_usuario }}" style="width: 100%"></select>
            {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group row">
            <label class="control-label text-left col-md-12" style="font-weight: bold; color: #979b9b;">Partes Vinculadas (Instructores o Funcionarios)</label>
            <div class="col-md-12">
                <select id="id_partes" class="form-control" name="id_usuario"></select>
                <button id="add-user-button" type="button" class="btn btn-warning float-right"
                    title="Adicionar Partes">
                    <i class="fa fa-plus"></i> Adicionar Partes
                </button>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3" style="font-weight: bold; color: #979b9b;">Justificación</label>
            <div class="col-md-12">
                {{ Form::textarea('justificacion', $motivocitacione->justificacion, ['class' => 'form-control' . ($errors->has('justificacion') ? ' is-invalid' : ''), 'placeholder' => 'Relacione a continuación los motivos o acciones por las cuales solicita el comité', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('justificacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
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
                            <td style="text-align:center;">{{ $parte->nombre }} {{ $parte->apellido }}</td>
                            <td class='status_at_text'>{{ $parte->status_at }}</td>
                            <td style="text-align:center;">
                                <button class="cambiar-estado btn btn-sm btn-warning" type='button'>Eliminar
                                    vinculado</button>
                                <input name='id_datos_usuario[]' value='{{ $parte->id_usuario }}' type='hidden'>
                                <input name='status_at_usuarios[]' value='{{ $parte->status_at }}' type='hidden'
                                    class='status_at_usuarios'>
                            </td>
                        </tr>
                    @endforeach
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
            {{ Form::text('created_at', $motivocitacione->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $motivocitacione->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $motivocitacione->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $motivocitacione->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>

    <script>
        // INSTRUCTOR SOLICITANTE
        $(document).ready(function() {
            // Initialize Select2
            $('#id_solicitantes').select2({
                placeholder: 'Buscar un usuario por cédula o nombre',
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

            var defaultValue = $('#id_solicitantes').data('default');
            if (defaultValue) {
                // Fetch the text for the default value from the server
                $.ajax({
                    url: '{{ url('get/partes/usuarios/id') }}',
                    dataType: 'json',
                    data: {
                        id: defaultValue
                    },
                    success: function(data) {
                        if (data && data.text) {
                            var option = new Option(data.text, data.id, true, true);
                            $('#id_solicitantes').append(option).trigger('change');
                        }
                    }
                });
            }
        });
    </script>

    <script>
        // APRENDICES VINCULADOS A LA SOLICITUD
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



    <script>
        // PARTES VINCULADAS A LA SOLICITUD
        $(document).ready(function() {
            // Initialize Select2
            $('#id_partes').select2({
                placeholder: 'Buscar un usuario por cédula o nombre',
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

            var defaultValue = $('#id_partes').data('default');
            if (defaultValue) {
                // Fetch the text for the default value from the server
                $.ajax({
                    url: '{{ url('get/partes/usuarios/id') }}',
                    dataType: 'json',
                    data: {
                        id: defaultValue
                    },
                    success: function(data) {
                        if (data && data.text) {
                            var option = new Option(data.text, data.id, true, true);
                            $('#id_partes').append(option).trigger('change');
                        }
                    }
                });
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            const userContainer = $('#user-input-container');
            const addUserButton = $('#add-user-button');
            const idParteSelect = $('#id_partes');
            let userCounter = 1;

            addUserButton.click(function() {
                const selectedOption = idParteSelect.select2('data')[0]; // Obtener el elemento seleccionado

                if (selectedOption) {
                    const idParte = selectedOption.id; // Obtener el ID del elemento seleccionado
                    const textParte = selectedOption.text.split('-')[1]
                        .trim(); // Dividir y eliminar espacios en blanco alrededor del nombre

                    const userRow = $('<tr></tr>');

                    const idParteColumn = $('<td style="text-align:center;"></td>').text(
                        idParte); // Mostrar ID en la tabla
                    userRow.append(idParteColumn);

                    const textParteColumn = $('<td style="text-align:center;"></td>').text(
                        textParte); // Mostrar solo el nombre en la tabla
                    userRow.append(textParteColumn);

                    const textStatusColumn = $('<td></td>').text('A'); // Establecer el estado como "A"
                    userRow.append(textStatusColumn);

                    const deleteButtonColumn = $(
                        '<td style="text-align:center;"></td>'); // Columna para el botón de eliminación
                    const deleteButton = $(
                        '<button class="btn btn-sm btn-danger">Eliminar vinculado</button>');

                    // Manejar el evento de clic para eliminar la fila
                    deleteButton.click(function() {
                        userRow.remove(); // Eliminar la fila de la tabla
                    });

                    deleteButtonColumn.append(deleteButton);
                    userRow.append(deleteButtonColumn);

                    const userInput = $('<input></input>', {
                        'type': 'hidden',
                        'name': 'id_datos_usuario[]',
                        'value': idParte
                    });
                    userRow.append(userInput);

                    const userInputStatus = $('<input></input>', {
                        'type': 'hidden',
                        'name': 'status_at_usuarios[]',
                        'value': 'A'
                    });
                    userRow.append(userInputStatus);

                    userContainer.append(userRow);

                    userCounter++;
                }
            });
            // Manejar el evento de clic en el botón "Cambiar estado"
            $('body').on('click', '.cambiar-estado', function() {
                const inputField = $(this).siblings(
                    '.status_at_usuarios');
                const statusField = $(this).parent().parent().find(
                    '.status_at_text'); // Obtener el campo de entrada relacionado
                const currentValue = inputField.val(); // Obtener el valor actual del campo

                // console.log(statusField);
                // Realizar el toggle entre "A" y "B"
                if (currentValue === 'A') {
                    inputField.val('B');
                    statusField.text('B');
                } else if (currentValue === 'B') {
                    inputField.val('A');
                    statusField.text('A');
                }
            });
        });
    </script>
</div>
