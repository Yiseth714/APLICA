<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('practicas.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>
<h4 class="card-title"><b>FORMULARIO DE CREACIÓN DE PRÁCTICAS</b></h4>
<h6 class="card-subtitle">Gestión de prácticas para registro en el sistema</h6>
<hr>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Id Práctica</label>
            {{ Form::text('id_practica', $practica->id_practica, ['class' => 'form-control' . ($errors->has('id_practica') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>


    @if (empty($practica->id_ficha_academica))
        <div class="col-md-6">
            <div class="form-group">
                <label for="id_ficha_academica">Id Ficha Academica</label>
                <input type="text" list="fichas-list" name="id_ficha_academica" id="id_ficha_academica"
                    class="form-control">
                <datalist id="fichas-list">
                    @foreach ($fichasAcademicas as $fichaAcademica)
                        <option value="{{ $fichaAcademica }}">
                    @endforeach
                </datalist>
            </div>
        </div>
        {{-- {{ Form::select('id_ficha_academica', $fichasAcademicas, null, ['class' => 'form-control']) }} --}}
    @else
        <div class="col-md-6">
            <div class="form-group">
                <label for="id_ficha_academica">Id Ficha Academica</label>
                {{ Form::text('id_ficha_academica', $practica->id_ficha_academica, ['class' => 'form-control', 'readonly' => true]) }}
            </div>
        </div>
    @endif

    <div class="col-md-6">
        <div class="form-group">
            <label>Responsable</label>
            {{ Form::select('responsable', $usuarios, $practica->responsable, ['class' => 'form-control' . ($errors->has('responsable') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('responsable', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            {{ Form::label('observacion') }}
            {{ Form::text('observacion', $practica->observacion, ['class' => 'form-control' . ($errors->has('observacion') ? ' is-invalid' : ''), 'placeholder' => 'Observacion']) }}
            {!! $errors->first('observacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
    </div>

    <div class="card-header bg-success mb-4">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Creado</label>
            {{ Form::text('created_at', $practica->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Actualización</label>
            {{ Form::text('updated_at', $practica->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Modificado</label>
            {{ Form::text('usermod_at', $practica->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            {{ Form::text('status_at', $practica->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
</div>
