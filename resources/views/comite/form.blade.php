<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('comites.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>
</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Información del comité</h6>
<hr>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Id Comité</label>
            {{ Form::text('id_comite', $comite->id_comite, ['class' => 'form-control' . ($errors->has('id_comite') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            {!! $errors->first('id_comite', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Inicio</label>
            {{ Form::date('finicio', $comite->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('finicio', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Fin</label>
            {{ Form::date('ffin', $comite->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('ffin', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Descargos</label>
            {{ Form::text('descargos', $comite->descargos, ['class' => 'form-control' . ($errors->has('descargos') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('descargos', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Id Tipo Decisión</label>
            {{ Form::select('id_tipo_decision', $tipodecisiones, $comite->id_tipo_decision, ['class' => 'form-control' . ($errors->has('id_tipo_decision') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_tipo_decision', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Decisión</label>
            {{ Form::text('decision', $comite->decision, ['class' => 'form-control' . ($errors->has('decision') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('decision', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Apelación</label>
            {{ Form::text('apelacion', $comite->apelacion, ['class' => 'form-control' . ($errors->has('apelacion') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('apelacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Id Estado Comité</label>
            {{ Form::select('id_estado_comite', $estadocomites, $comite->id_estado_comite, ['class' => 'form-control' . ($errors->has('id_estado_comite') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_estado_comite', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Id Motivo Citación</label>
            {{ Form::select('id_motivo_citacion', $motivocitaciones, $comite->id_motivo_citacion, ['class' => 'form-control' . ($errors->has('id_motivo_citacion') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_motivo_citacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>

    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>

    <div class="col-md-6">
        <div class="form-group">
            <label>Creado</label>
            {{ Form::text('created_at', $comite->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Actualizado</label>
            {{ Form::text('updated_at', $comite->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Modificado</label>
            {{ Form::text('usermod_at', $comite->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            {{ Form::text('status_at', $comite->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
</div>
