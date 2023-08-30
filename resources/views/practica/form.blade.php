<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('practicas.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>
<h4 class="card-title"><b>FORMULARIO DE CREACION DE PRACTICAS</b></h4>
<h6 class="card-subtitle">Gestión de practicas registradas en el sistema</h6>
<div class="box box-info padding-1">
    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label>Id Practica</label>
                @if(isset($practica->id_practica)) <!-- Verificamos si estamos en el formulario de edición -->
                    {{ Form::text('id_practica', $practica->id_practica, ['class' => 'form-control', 'readonly' => 'readonly']) }}
                @else <!-- Si no, estamos en el formulario de creación y permitimos editar el campo -->
                    {{ Form::text('id_practica', $practica->id_practica, ['class' => 'form-control' . ($errors->has('id_practica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                @endif
                {!! $errors->first('id_practica', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="id_ficha_academica">Id Ficha Academica</label>
                <select name="id_ficha_academica" id="id_ficha_academica" class="form-control">
                    <option value="">Seleccione una ficha</option>
                    @foreach($fichasAcademicas as $fichaAcademica)
                        <option value="{{ $fichaAcademica->id_ficha_academica }}">{{ $fichaAcademica->id_ficha_academica }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="id_ficha_academica">Instructor asignado al seguimiento </label>
                <select name="id_ficha_academica" id="id_ficha_academica" class="form-control">
                    <option value="">Seleccione un instructor</option>
                    @foreach($usuarioInstructor as $instructor)
                        <option value="{{ $instructor->nombre }}">{{ $instructor->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('observacion') }}
                {{ Form::text('observacion', $practica->observacion, ['class' => 'form-control' . ($errors->has('observacion') ? ' is-invalid' : ''), 'placeholder' => 'Observacion']) }}
                {!! $errors->first('observacion', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $usuario->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $usuario->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>
</div>