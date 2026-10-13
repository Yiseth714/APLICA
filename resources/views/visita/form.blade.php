<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="javascript:window.history.back();" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Visitas seguimiento a práctica</h6>
<hr><br>

<div class="row">
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Registro</label>
            {{ Form::text('id_visita', $visita->id_visita, ['class' => 'form-control' . ($errors->has('id_visita') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Fecha Visita</label>
            {{ Form::date('fecha', $visita->fecha, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Practicante</label>
            <select id="id_usuario_select2" class="form-control" name="id_usuario"
                data-default="{{ $visita->id_usuario }}" style="width: 100%"></select>
            {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label style="font-weight: bold; color: #979b9b;" class="control-label text-left col-md-3">Atendido por</label>
            <div class="col-md-12">
                {{ Form::textarea('atendido', $visita->atendido, ['class' => 'form-control' . ($errors->has('atendido') ? ' is-invalid' : ''), 'placeholder' => '', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('atendido', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label style="font-weight: bold; color: #979b9b;" class="control-label text-left col-md-3">Observaciones</label>
            <div class="col-md-12">
                {{ Form::textarea('observaciones', $visita->observaciones, ['class' => 'form-control' . ($errors->has('observaciones') ? ' is-invalid' : ''), 'placeholder' => '', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('observaciones', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Archivo / Documento de la Visita</label>
            <h6 class="card-title">(Carga acá tu documento de seguimiento en PDF o imagen)</h6>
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
                <small class="form-text text-muted">Seleccione un archivo nuevo si desea adjuntar o reemplazar el documento de esta visita.</small>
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
            {{ Form::text('created_at', $visita->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $visita->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $visita->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $visita->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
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
