<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('grupos.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Información de grupo</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Id</label>
            {{ Form::text('id_grupo', $grupo->id_grupo, ['class' => 'form-control' . ($errors->has('id_grupo') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
            {!! $errors->first('id_grupo', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Código Ficha Académica</label>
            <select id="id_ficha_academica_select2" class="form-control" name="id_ficha_academica" style="width: 100%">
                @foreach ($fichasacademicasList as $ficha)
                    <option value="{{ $ficha->id_ficha_academica }}"
                        {{ $ficha->id_ficha_academica == $grupo->id_ficha_academica ? 'selected' : '' }}>
                        {{ $ficha->id_ficha_academica }} - {{ $ficha->descripcion }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            @if (empty($grupo->id_usuario))
                <label style="font-weight: bold; color: #979b9b;">Id de usuario y nombre completo</label>
                <select id="id_usuario_select2" class="form-control" name="id_usuario"
                    data-default="{{ $grupo->id_usuario }}" style="width: 100%"></select>
                {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            @else
                <label style="font-weight: bold; color: #979b9b;">Id de usuario y nombre completo</label>
                <input type="text" class="form-control"
                    value="{{ $grupo->id_usuario }} - {{ $grupo->usuario->nombre }} {{ $grupo->usuario->apellido }}"
                    readonly>
                {{ Form::hidden('id_usuario', $grupo->id_usuario) }}
            @endif
        </div>
    </div>

    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>

    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Creado</label>
            {{ Form::text('created_at', $grupo->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $grupo->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $grupo->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $grupo->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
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

            // Initialize Select2 for ficha académica
            $('#id_ficha_academica_select2').select2({
                placeholder: 'Buscar una ficha por código o descripción',
                ajax: {
                    url: '{{ url('get/grupos/fichas') }}',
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
        });
    </script>
</div>
