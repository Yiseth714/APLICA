<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('novedades.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Novedades asociadas a los usuarios del sistema</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Id Novedad</label>
            {{ Form::text('id_novedad', $novedade->id_novedad, ['class' => 'form-control' . ($errors->has('id_novedad') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            {{-- {!! $errors->first('id_novedad', '<div class="invalid-feedback">Este campo es requerido</div>') !!} --}}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Tipo Novedad</label>
            {{-- DE ESTA MANERA SE GENERA LA CONULTA PARA QUE CARGUE EL NOMBRE QUE PROVIENE DE OTRA TABLA --}}
            {{ Form::select('id_tipo_novedad', $tiponovedade, $novedade->id_tipo_novedad, ['class' => 'form-control' . ($errors->has('id_tipo_novedad') ? ' is-invalid' : ''), 'placeholder' => 'Seleccione un tipo de novedad']) }}
            {!! $errors->first('id_tipo_novedad', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Categoría</label>
            {{ Form::select('categoria', ['E' => 'E (Excusa)', 'F' => 'F (Falta)', 'R' => 'R (Retraso)', 'O' => 'O (Observación)'], $novedade->categoria, ['class' => 'form-control' . ($errors->has('categoria') ? ' is-invalid' : ''), 'placeholder' => 'Seleccione una categoría']) }}
            {!! $errors->first('categoria', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    @if ($modo == 'Crear')
        <div class="col-md-4">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Ficha Académica</label>
                <select id="id_ficha_academica_select2" class="form-control" name="id_ficha_academica"
                    data-default="{{ old('id_ficha_academica', $novedade->id_ficha_academica) }}"
                    style="width: 100%"></select>
                {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Fecha de la novedad</label>
                <input type="date" class="form-control" id="fechadia" name="fechadia"
                    value="{{ old('fechadia') }}" />
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label style="font-weight: bold; color: #979b9b;">Sesión (horario de la asistencia)</label>
                <select id="id_asistencia_select2" class="form-control" name="id_asistencia"
                    data-default="{{ old('id_asistencia') }}"
                    style="width: 100%"></select>
                {!! $errors->first('id_asistencia', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    @elseif($modo == "Editar")
    <div class="col-md-4">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Ficha Académica</label>
            <input type="text" class="form-control" id="id_ficha_academica" name="id_ficha_academica"
                value="" readonly />
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Fecha de la novedad</label>
            <input type="date" class="form-control" id="fechadia" name="fechadia" value="" readonly/>
        </div>
    </div>
    @endif
    <div class="col-md-12">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Id de usuario y nombre completo</label>
            @if ($modo == 'Crear')
                <select id="id_usuario_select2" class="form-control" name="id_usuario"
                    data-default="{{ old('id_usuario', $novedade->id_usuario) }}" style="width: 100%"></select>
            @else
                <select id="id_usuario_select2" class="form-control" name="id_usuario"
                    data-default="{{ $novedade->id_usuario }}" style="width: 100%"></select>
            @endif
            {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Justificación</label>
            {{ Form::textarea('justificacion', $novedade->justificacion, ['class' => 'form-control' . ($errors->has('justificacion') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('justificacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Archivo / Documento Adjunto (Opcional)</label>
            <h6 class="card-title">(Carga acá tu excusa, incapacidad o soporte en PDF o imagen)</h6>
            @if (!empty($documento->id_documento) && (!empty($documento->url) || !empty($documento->archivo)))
                <div class="mt-2 mb-3 p-3 bg-light rounded border">
                    <strong><span style="font-size: 1.05em;"><i class="fa fa-paperclip text-success"></i> Archivo actual:</span></strong>
                    <span class="badge badge-info ml-1" style="font-size: 0.9em;">{{ $documento->nombre }}</span>
                    <div class="mt-2">
                        <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $documento->id_documento) }}', '{{ $documento->nombre }}', '{{ pathinfo($documento->url ?: $documento->nombre, PATHINFO_EXTENSION) }}')" class="btn btn-success btn-sm mr-1">
                            <i class="fa fa-search-plus"></i> Previsualizar
                        </a>
                        <a href="{{ route('documentos.descargar', $documento->id_documento) }}" target="_blank" class="btn btn-outline-primary btn-sm mr-1">
                            <i class="fa fa-external-link"></i> Abrir en pestaña
                        </a>
                        <a href="{{ route('documentos.forzarDescargar', $documento->id_documento) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fa fa-download"></i> Descargar
                        </a>
                    </div>
                </div>
            @endif
            <div id="fileInputContainer">
                <input type="file" id="input-file-now" class="dropify file-input" name="file" data-max-file-size="10M" data-allowed-file-extensions="pdf png jpg jpeg doc docx xls xlsx" />
                <small class="form-text text-muted">Seleccione un archivo si desea adjuntar o reemplazar el documento de esta novedad.</small>
            </div>
            @if ($documento->url)
                <input type="hidden" name="oldFile" value="{{ $documento->url }}" />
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
            {{ Form::text('created_at', $novedade->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $novedade->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $novedade->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $novedade->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Resuelve el texto de un valor ya seleccionado y lo agrega al Select2.
            function restaurarSeleccion($select, url, id) {
                return $.ajax({
                    url: url,
                    dataType: 'json',
                    data: { id: id },
                    success: function(data) {
                        if (data && data.text) {
                            $select.append(new Option(data.text, data.id, true, true)).trigger('change');
                        }
                    }
                });
            }

            @if ($modo == 'Crear')
                var fichaPorDefecto = $('#id_ficha_academica_select2').data('default');
                var usuarioPorDefecto = $('#id_usuario_select2').data('default');

                $('#id_ficha_academica_select2').select2({
                    placeholder: 'Buscar una ficha académica activa',
                    ajax: {
                        url: '{{ url('get/novedades/fichas') }}',
                        dataType: 'json',
                        delay: 250,

                        data: function(params) {
                            return {
                                q: params.term,
                                page: params.page || 1
                            };
                        },
                        processResults: function(data) {
                            // 'pagination.more' hace que Select2 pida el siguiente bloque al hacer scroll.
                            return {
                                results: data.results,
                                pagination: data.pagination
                            };
                        },
                        cache: false
                    }
                });

                $('#id_usuario_select2').select2({
                    placeholder: 'Seleccione una ficha académica primero',
                    disabled: true,
                    ajax: {
                        url: '{{ url('get/novedades/aprendices') }}',
                        dataType: 'json',
                        delay: 250,

                        data: function(params) {
                            return {
                                q: params.term,
                                id_ficha_academica: $('#id_ficha_academica_select2').val()
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data
                            };
                        },
                        // Sin caché: los resultados dependen de la ficha seleccionada.
                        cache: false
                    }
                });

                function sincronizarBuscadorAprendices() {
                    $('#id_usuario_select2').prop('disabled', !$('#id_ficha_academica_select2').val());
                }

                // Una ficha puede tener varias asistencias por día, así que la
                // novedad debe apuntar a una sesión concreta y no solo a la fecha.
                $('#id_asistencia_select2').select2({
                    placeholder: 'Seleccione la ficha y la fecha primero',
                    disabled: true,
                    ajax: {
                        url: '{{ url('get/novedades/asistencias') }}',
                        dataType: 'json',
                        delay: 250,

                        data: function(params) {
                            return {
                                q: params.term,
                                id_ficha_academica: $('#id_ficha_academica_select2').val(),
                                fecha: $('#fechadia').val()
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data
                            };
                        },
                        // Sin caché: las sesiones dependen de la ficha y la fecha elegidas.
                        cache: false
                    }
                });

                function sincronizarBuscadorSesiones() {
                    var hayFicha = !!$('#id_ficha_academica_select2').val();
                    var hayFecha = !!$('#fechadia').val();
                    $('#id_asistencia_select2').prop('disabled', !(hayFicha && hayFecha));
                    if (!hayFecha) {
                        $('#id_asistencia_select2').val(null).trigger('change');
                    }
                }

                // Tras un error de validación se repuebla la sesión elegida: el
                // endpoint devuelve todas las de esa fecha y se elige la que coincide.
                function restaurarSesion(id) {
                    var $select = $('#id_asistencia_select2');
                    $select.empty();
                    $.getJSON('{{ url('get/novedades/asistencias') }}', {
                        id_ficha_academica: $('#id_ficha_academica_select2').val(),
                        fecha: $('#fechadia').val()
                    }, function(data) {
                        data.forEach(function(o) {
                            $select.append(new Option(o.text, o.id, String(o.id) === String(id), String(o.id) === String(id)));
                        });
                        $select.trigger('change');
                    });
                }

                var sesionPorDefecto = $('#id_asistencia_select2').data('default');

                $('#id_ficha_academica_select2').on('change', function() {
                    // La ficha define qué apprentices y qué sesiones existen: se descarta
                    // lo anterior, que puede no pertenecer a la nueva.
                    $('#id_usuario_select2').val(null).trigger('change');
                    $('#id_asistencia_select2').val(null).trigger('change');
                    sincronizarBuscadorAprendices();
                    sincronizarBuscadorSesiones();
                });

                $('#fechadia').on('change', function() {
                    $('#id_asistencia_select2').val(null).trigger('change');
                    sincronizarBuscadorSesiones();
                });

                if (fichaPorDefecto) {
                    // El aprendiz solo se repuebla después de resuelta la ficha.
                    restaurarSeleccion($('#id_ficha_academica_select2'),
                        '{{ url('get/novedades/fichas/id') }}', fichaPorDefecto)
                        .then(function() {
                            sincronizarBuscadorSesiones();
                            if (sesionPorDefecto) {
                                restaurarSesion(sesionPorDefecto);
                            }
                            if (usuarioPorDefecto) {
                                restaurarSeleccion($('#id_usuario_select2'),
                                    '{{ url('get/grupos/usuarios/id') }}', usuarioPorDefecto);
                            }
                        });
                } else {
                    sincronizarBuscadorAprendices();
                    sincronizarBuscadorSesiones();
                    if (usuarioPorDefecto) {
                        restaurarSeleccion($('#id_usuario_select2'),
                            '{{ url('get/grupos/usuarios/id') }}', usuarioPorDefecto);
                    }
                }
            @else
                $('#id_usuario_select2').select2({
                    placeholder: 'Buscar un usuario por cédula o nombre',
                    ajax: {
                        url: '{{ url('get/grupos/usuarios') }}',
                        dataType: 'json',
                        delay: 250,

                        data: function(params) {
                            return {
                                q: params.term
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
                    restaurarSeleccion($('#id_usuario_select2'),
                        '{{ url('get/grupos/usuarios/id') }}', defaultValue);
                }
            @endif
        });
    </script>
</div>
