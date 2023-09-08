<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('detalle-practica.index') }}" class="btn btn-circle btn-success float-right mr-2"
        data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
</div>
<h4 class="card-title"><b>FORMULARIO DE ASIGNACION DE PRACTICAS</b></h4>
<h6 class="card-subtitle">Gestión de practicas por aprendiz</h6>
<div class="box box-info padding-2">
    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('id_detalle_practica') }}
                {{ Form::text('id_detalle_practica', $detallePractica->id_detalle_practica, ['class' => 'form-control' . ($errors->has('id_detalle_practica') ? ' is-invalid' : ''), 'placeholder' => 'Id Detalle Practica']) }}
                {!! $errors->first('id_detalle_practica', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('id_practica') }}
                {{ Form::text('id_practica', $detallePractica->id_practica, ['class' => 'form-control' . ($errors->has('id_practica') ? ' is-invalid' : ''), 'placeholder' => 'Id Practica']) }}
                {!! $errors->first('id_practica', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('id_usuario') }}
                {{ Form::text('id_usuario', $detallePractica->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => 'Id Usuario']) }}
                {!! $errors->first('id_usuario', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('nit_empresa') }}
                {{ Form::text('nit_empresa', $detallePractica->nit_empresa, ['class' => 'form-control' . ($errors->has('nit_empresa') ? ' is-invalid' : ''), 'placeholder' => 'Nit Empresa']) }}
                {!! $errors->first('nit_empresa', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('nom_empresa') }}
                {{ Form::text('nom_empresa', $detallePractica->nom_empresa, ['class' => 'form-control' . ($errors->has('nom_empresa') ? ' is-invalid' : ''), 'placeholder' => 'Nom Empresa']) }}
                {!! $errors->first('nom_empresa', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('especialidad') }}
                {{ Form::text('especialidad', $detallePractica->especialidad, ['class' => 'form-control' . ($errors->has('especialidad') ? ' is-invalid' : ''), 'placeholder' => 'Especialidad']) }}
                {!! $errors->first('especialidad', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('id_tipo_practica') }}
                {{ Form::text('id_tipo_practica', $detallePractica->id_tipo_practica, ['class' => 'form-control' . ($errors->has('id_tipo_practica') ? ' is-invalid' : ''), 'placeholder' => 'Id Tipo Practica']) }}
                {!! $errors->first('id_tipo_practica', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('finicio') }}
                {{ Form::text('finicio', $detallePractica->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => 'Finicio']) }}
                {!! $errors->first('finicio', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('ffin') }}
                {{ Form::text('ffin', $detallePractica->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => 'Ffin']) }}
                {!! $errors->first('ffin', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('jornada') }}
                {{ Form::text('jornada', $detallePractica->jornada, ['class' => 'form-control' . ($errors->has('jornada') ? ' is-invalid' : ''), 'placeholder' => 'Jornada']) }}
                {!! $errors->first('jornada', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('id_etapa') }}
                {{ Form::text('id_etapa', $detallePractica->id_etapa, ['class' => 'form-control' . ($errors->has('id_etapa') ? ' is-invalid' : ''), 'placeholder' => 'Id Etapa']) }}
                {!! $errors->first('id_etapa', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('cod_municipio') }}
                {{ Form::text('cod_municipio', $detallePractica->cod_municipio, ['class' => 'form-control' . ($errors->has('cod_municipio') ? ' is-invalid' : ''), 'placeholder' => 'Cod Municipio']) }}
                {!! $errors->first('cod_municipio', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('id_estado_practicante') }}
                {{ Form::text('id_estado_practicante', $detallePractica->id_estado_practicante, ['class' => 'form-control' . ($errors->has('id_estado_practicante') ? ' is-invalid' : ''), 'placeholder' => 'Id Estado Practicante']) }}
                {!! $errors->first('id_estado_practicante', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('bitacora') }}
                {{ Form::text('bitacora', $detallePractica->bitacora, ['class' => 'form-control' . ($errors->has('bitacora') ? ' is-invalid' : ''), 'placeholder' => 'Bitacora']) }}
                {!! $errors->first('bitacora', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('observacion') }}
                {{ Form::text('observacion', $detallePractica->observacion, ['class' => 'form-control' . ($errors->has('observacion') ? ' is-invalid' : ''), 'placeholder' => 'Observacion']) }}
                {!! $errors->first('observacion', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="card-header bg-success mb-4">
            <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('usermod_at') }}
                {{ Form::text('usermod_at', $detallePractica->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => 'Usermod At']) }}
                {!! $errors->first('usermod_at', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('status_at') }}
                {{ Form::text('status_at', $detallePractica->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => 'Status At']) }}
                {!! $errors->first('status_at', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
    </div>
</div>
