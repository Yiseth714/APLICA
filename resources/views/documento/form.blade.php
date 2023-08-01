<div class="float-right">
    <button type="submit" class="btn btn-circle btn-info float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('documentos.index') }}" class="btn btn-circle btn-info float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Documentos asociados a las novedades de los usuarios</h6>

<div class="row">

    <div class="row p-t-20">
        <div class="col-md-6">
            <div class="form-group">
                <label>Id Documento</label>
                {{ Form::text('id_documento', $documento->id_documento, ['class' => 'form-control' . ($errors->has('id_documento') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}  
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Novedad</label>
                {{-- DE ESTA MANERA SE GENERA LA CONULTA PARA QUE CARGUE EL NOMBRE QUE PROVIENE DE
                OTRA TABLA --}}
                {{ Form::select('id_novedad', $novedadList, $documento->id_novedad, ['class' => 'form-control' . ($errors->has('id_novedad') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_novedad', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>

    <div class="row p-t-20">
        <div class="col-md-6">
            <div class="form-group">
                <label>Nombre del Documento</label>
                {{ Form::text('nombre', $documento->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('nombre', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>

    <div class="row p-t-20">
        {{-- <div class="col-md-6">
            <div class="form-group">
                <label>Url Documento</label>
                <h6 class="card-title">(Carga acá tú documento)</h6>
                <input type="file" id="input-file-now" class="dropify" name="file" />
                <input type="hidden" id="input-file-now" class="dropify" name="oldFile" value="{{ $documento->url }}" />
                @if($documento->url)
                <div class="mt-4"><strong><span style="font-size: 1.4em;">Archivo actual:  </span></strong><a href="{{ asset('storage/' . $documento->url) }}"
                    target="_blank">{{ $documento->nombre }}</a></div>
                @endif
            </div>
        </div> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Url Documento</label>
                <h6 class="card-title">(Carga acá tú documento)</h6>
                @if ($documento->url)
                    <div class="mt-4">
                        <strong><span style="font-size: 1.4em;">Archivo actual:  </span></strong>
                        <a href="{{ asset('storage/' . $documento->url) }}" target="_blank">{{ $documento->nombre }}</a>
                    </div>
                @endif
                <div id="fileInputContainer">
                    <input type="file" id="input-file-now" class="dropify file-input" name="file" />
                </div>
                @if ($documento->url)
                    <input type="hidden" name="oldFile" value="{{ $documento->url }}" />
                @endif
            </div>
        </div>
        
    </div>

    <div class="card-header bg-info">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Creado</label>
                {{ Form::text('created_at', $documento->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $documento->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>
    <!--/row-->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $documento->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $documento->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.querySelector('.file-input');
            const oldFileInput = document.querySelector('[name="oldFile"]');
    
            if (oldFileInput && oldFileInput.value !== '') {
                // Si hay una URL anterior, ocultamos el campo de entrada de archivo
                fileInput.style.display = 'none';
            } else {
                // Si no hay URL anterior, ocultamos el campo de entrada de archivo
                oldFileInput.style.display = 'none';
            }
        });
    </script>
    
</div>
