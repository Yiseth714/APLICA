<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('comites.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Información del comité</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Id</label>
            {{ Form::text('id_comite', $comite->id_comite, ['class' => 'form-control' . ($errors->has('id_comite') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            {!! $errors->first('id_comite', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado Comité</label>
            <input type="text" class="form-control" value="{{ $estadocomites[$comite->id_estado_comite] }}" readonly>
            {{ Form::hidden('id_estado_comite', $comite->id_estado_comite) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Instructor Solicitante</label>
            @if ($isCreating)
                {{ Form::select('id_motivo_citacion', $motivocitaciones, null, ['class' => 'form-control' . ($errors->has('id_motivo_citacion') ? ' is-invalid' : ''), 'placeholder' => 'Seleccione un solicitante']) }}
            @else
                <input type="text" class="form-control"
                    value="{{ $comite->motivocitacione->solicitante }} - {{ $comite->motivocitacione->solicitanteUsuario->nombre }} {{ $comite->motivocitacione->solicitanteUsuario->apellido }}"
                    readonly>
                {{ Form::hidden('id_motivo_citacion', $comite->id_motivo_citacion) }}
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Aprendiz Vinculado</label>
            @if ($comite->motivocitacione)
                <input type="text" class="form-control"
                    value="{{ $comite->motivocitacione->id_usuario }} - {{ $comite->motivocitacione->usuarios->nombre }} {{ $comite->motivocitacione->usuarios->apellido }}"
                    readonly>
            @else
                <input type="text" class="form-control" id="id_usuario" name="id_usuario"
                    value="{{ old('id_usuario', isset($comite->motivocitacione) ? $comite->motivocitacione->id_usuario : '') }} {{ old('nombre', isset($comite->motivocitacione->usuarios) ? $comite->motivocitacione->usuarios->nombre : '') }} {{ old('apellido', isset($comite->motivocitacione->usuarios) ? $comite->motivocitacione->usuarios->apellido : '') }}"
                    disabled>
            @endif
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Fecha Inicio</label>
            {{ Form::date('finicio', $comite->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('finicio', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label" id="horaI">Hora de
                inicio</label>&nbsp;&nbsp;(ejm - 10:00 &nbsp;/24Hrs)
            {{ Form::text('hora', $comite->hora, [
                'class' => 'form-control' . ($errors->has('hora') ? ' is-invalid' : ''),
                'placeholder' => 'HH:MM',
                'data-rule' => 'formatoHora',
            ]) }}
            @if ($errors->has('hora'))
                <span id="hora-error"
                    class="invalid-feedback">{{ $errors->first('hora', 'El campo es requerido y el formato de hora utilizado debe ser HH:MM') }}</span>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Decisión Comité</label>
            {{ Form::select('id_tipo_decision', $tipodecisiones, $comite->id_tipo_decision, ['class' => 'form-control' . ($errors->has('id_tipo_decision') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_tipo_decision', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3"
                style="font-weight: bold; color: #979b9b;">Reglamento</label>
            <div class="col-md-12">
                {{ Form::textarea('reglamento', $comite->reglamento, ['class' => 'form-control' . ($errors->has('reglamento') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar los apartados del reglamento', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('reglamento', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3" style="font-weight: bold; color: #979b9b;">Descargos</label>
            <div class="col-md-12">
                {{ Form::textarea('descargos', $comite->descargos, ['class' => 'form-control' . ($errors->has('descargos') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar los descargos fijados en el comité', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('descargos', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3" style="font-weight: bold; color: #979b9b;">Decisiones a
                llevar a cabo</label>
            <div class="col-md-12">
                {{ Form::textarea('decision', $comite->decision, ['class' => 'form-control' . ($errors->has('decision') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar la decisión que se ha tomado en el comité', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('decision', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3" style="font-weight: bold; color: #979b9b;">Apelación</label>
            <div class="col-md-12">
                {{ Form::textarea('apelacion', $comite->apelacion, ['class' => 'form-control' . ($errors->has('apelacion') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar una apelación de ser necesario', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('apelacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group row">
            <label class="control-label text-left col-md-6" style="font-weight: bold; color: #979b9b;">Partes
                Vinculadas</label>
            <div class="col-md-12">
                <select id="id_partes" class="form-control" name="id_usuario" style="width: 100%"></select>
            </div>
        </div>
    </div>
    <div class="col-md-3 d-flex justify-content-center align-items-center">
        <div class="bg-light p-3 rounded">
            <div class="form-group">
                <button id="add-user-button" type="button" class="btn btn-warning float-right btn-lg"
                    title="Adicionar Partes">
                    <i class="fa fa-plus"></i>Adicionar Partes
                </button>
            </div>
        </div>
    </div>
    <div class="col-md-3 d-flex justify-content-center align-items-center">
        <div class="bg-light p-3 rounded">
            <div class="form-group">
                <a href="{{ route('planmejoramientos.create', ['id_comite' => $comite->id_comite]) }}" type="button"
                    class="btn btn-danger float-right btn-lg border radio-col-black"
                    title="Generar plan mejoramiento">Plan
                    Mejorameinto</a>
            </div>
        </div>
    </div>
</div>

<h4 class="card-title"><br><b>PARTES VINCULADAS AL COMITÉ</b></h4>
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
                                <input name='id_usuario[]' value='{{ $parte->id_usuario }}' type='hidden'>
                                <input name='status_at_usuarios[]' value='{{ $parte->status_at }}' type='hidden'
                                    class='status_at_usuarios'>
                            </td>
                        </tr>
                    @endforeach
                    <!-- User input fields will be added here dynamically -->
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
            {{ Form::text('created_at', $comite->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $comite->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $comite->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $comite->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#id_partes').select2({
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

            var defaultValue = $('#id_partes').data('default');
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
                        'name': 'id_usuario[]',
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
    <script>
        $(document).ready(function() {
            // Configurar regla de validación personalizada
            $.validator.addMethod("formatoHora", function(value, element) {
                var regex = /^(0?[1-9]|1[0-9]|2[0-3]):[0-5][0-9]$/
                ';
                var regex = null = /^(0?[1-9]|1[0-9]|2[0-3]):[0-5][0-9]$/
                ';
                return regex.test(value);
            }, "El formato de hora es inválido. Debe ser en formato HH:MM (por ejemplo, 12:34).");

            // Configurar validación en el formulario
            $("#tuFormularioID").validate({
                rules: {
                    hora: {
                        formatoHora: true
                    }
                }
            });
        });
    </script>
</div>
