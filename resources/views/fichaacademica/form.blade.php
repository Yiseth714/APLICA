<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('fichaacademicas.index') }}" class="btn btn-circle btn-success float-right mr-2"
        data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Plan de estudio para un programa académico</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Código Ficha Académica</label>
            {{ Form::text('id_ficha_academica', $fichaacademica->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">:message</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Programa</label>
            {{ Form::select('id_programa', $programas, $fichaacademica->id_programa, ['class' => 'form-control' . ($errors->has('id_programa') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_programa', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Fecha Inicio</label>
            {{ Form::date('finicio', $fichaacademica->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('finicio', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Fecha Fin</label>
            {{ Form::date('ffin', $fichaacademica->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('ffin', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;" class="control-label">Instructor Gestor</label>
            {{ Form::select('instructor', $instructores, $fichaacademica->instructor, ['class' => 'form-control' . ($errors->has('instructor') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar instructor']) }}
            {!! $errors->first('instructor', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label style="font-weight: bold; color: #979b9b;" class="control-label text-left col-md-3">Descripción de la ficha académica</label>
            <div class="col-md-12">
                {{ Form::textarea('descripcion', $fichaacademica->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => '', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('ffin', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>

    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>

    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Creado</label>
            {{ Form::text('created_at', $fichaacademica->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $fichaacademica->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $fichaacademica->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $fichaacademica->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
</div>
