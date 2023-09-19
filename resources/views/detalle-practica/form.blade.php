<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('detalle-practica.index') }}" class="btn btn-circle btn-success float-right mr-2"
        data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Gestión de practicas por aprendiz</h6>
<div class="box box-info padding-2">
    <div class="row">

        <div class="col-md-6">
            <div class="form-group">
                <label>Id Detalle Practica</label>
                {{ Form::text('id_detalle_practica', $detallePractica->id_detalle_practica, ['class' => 'form-control' . ($errors->has('id_detalle_practica') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Id Practica</label>
                @if(empty($detallePractica->id_practica))
                {{ Form::select('id_practica', $idPractica, $idPractica, ['class' => 'form-control' . ($errors->has('id_practica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_practica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                @else 
                {{ Form::text('id_practica', $detallePractica->id_practica, ['class' => 'form-control', 'readonly' => true]) }}
                @endif
            </div>
        </div>


        <div class="col-md-6">
            <div class="form-group">
                <label>Id Usuario</label>
                @if(empty($detallePractica->id_usuario))
                {{ Form::select('id_usuario', $idUsuario, $detallePractica->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}    
                @else
                {{ Form::text('id_usuario', $detallePractica->id_usuario, ['class' => 'form-control', 'readonly' =>true]) }} 
                @endif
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
                <label>Id Tipo Practica</label>
                {{ Form::select('id_tipo_practica', $idTipoPractica, $detallePractica->id_tipo_practica, ['class' => 'form-control' . ($errors->has('id_tipo_practica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_tipo_practica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('Fecha de inicio') }}
                {{ Form::input('date', 'finicio', $detallePractica->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => 'Finicio']) }}
                {!! $errors->first('finicio', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('Fecha de finalizacion') }}
                {{ Form::input('date', 'ffin', $detallePractica->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => 'Ffin']) }}
                {!! $errors->first('ffin', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('jornada', 'Jornada') }}
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jornada" id="diurna" value="d"
                        {{ $detallePractica->jornada === 'd' ? 'checked' : '' }}>
                    <label class="form-check-label" for="diurna">
                        Diurna
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jornada" id="nocturna" value="n"
                        {{ $detallePractica->jornada === 'n' ? 'checked' : '' }}>
                    <label class="form-check-label" for="nocturna">
                        Nocturna
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jornada" id="mixta" value="m"
                        {{ $detallePractica->jornada === 'm' ? 'checked' : '' }}>
                    <label class="form-check-label" for="mixta">
                        Mixta
                    </label>
                </div>
                {!! $errors->first('jornada', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Id Etapa</label>
                {{ Form::select('id_etapa', $idEtapa, $detallePractica->id_etapa, ['class' => 'form-control' . ($errors->has('id_etapa') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_etapa', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Codigo Municipio</label>
                {{ Form::select('cod_municipio', $codigoMunicipioNombre, $detallePractica->cod_municipio, ['class' => 'form-control' . ($errors->has('cod_municipio') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('cod_municipio', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Estado practicante</label>
                {{ Form::select('id_estado_practicante', $idEstadoPracticantes, $detallePractica->id_estado_practicante, ['class' => 'form-control' . ($errors->has('id_estado_practicante') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_estado_practicante', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('bitacora') }}
                {{ Form::input('date', 'bitacora', $detallePractica->bitacora, ['class' => 'form-control' . ($errors->has('bitacora') ? ' is-invalid' : ''), 'placeholder' => 'Bitacora']) }}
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
                <label>Creado</label>
                {{ Form::text('created_at', $detallePractica->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $detallePractica->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $detallePractica->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $detallePractica->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

    </div>


</div>
