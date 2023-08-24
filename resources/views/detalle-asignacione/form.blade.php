<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('id_detalle_asignacion') }}
            {{ Form::text('id_detalle_asignacion', $detalleAsignacione->id_detalle_asignacion, ['class' => 'form-control' . ($errors->has('id_detalle_asignacion') ? ' is-invalid' : ''), 'placeholder' => 'Id Detalle Asignacion']) }}
            {!! $errors->first('id_detalle_asignacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_asignacion_ambiente') }}
            {{ Form::text('id_asignacion_ambiente', $detalleAsignacione->id_asignacion_ambiente, ['class' => 'form-control' . ($errors->has('id_asignacion_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Id Asignacion Ambiente']) }}
            {!! $errors->first('id_asignacion_ambiente', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_numero_placa') }}
            {{ Form::text('id_numero_placa', $detalleAsignacione->id_numero_placa, ['class' => 'form-control' . ($errors->has('id_numero_placa') ? ' is-invalid' : ''), 'placeholder' => 'Id Numero Placa']) }}
            {!! $errors->first('id_numero_placa', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('verificacion') }}
            {{ Form::text('verificacion', $detalleAsignacione->verificacion, ['class' => 'form-control' . ($errors->has('verificacion') ? ' is-invalid' : ''), 'placeholder' => 'Verificacion']) }}
            {!! $errors->first('verificacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_tipo_novedad') }}
            {{ Form::text('id_tipo_novedad', $detalleAsignacione->id_tipo_novedad, ['class' => 'form-control' . ($errors->has('id_tipo_novedad') ? ' is-invalid' : ''), 'placeholder' => 'Id Tipo Novedad']) }}
            {!! $errors->first('id_tipo_novedad', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('novedad') }}
            {{ Form::text('novedad', $detalleAsignacione->novedad, ['class' => 'form-control' . ($errors->has('novedad') ? ' is-invalid' : ''), 'placeholder' => 'Novedad']) }}
            {!! $errors->first('novedad', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('solucionado') }}
            {{ Form::text('solucionado', $detalleAsignacione->solucionado, ['class' => 'form-control' . ($errors->has('solucionado') ? ' is-invalid' : ''), 'placeholder' => 'Solucionado']) }}
            {!! $errors->first('solucionado', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('usermod_at') }}
            {{ Form::text('usermod_at', $detalleAsignacione->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => 'Usermod At']) }}
            {!! $errors->first('usermod_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('status_at') }}
            {{ Form::text('status_at', $detalleAsignacione->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => 'Status At']) }}
            {!! $errors->first('status_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>