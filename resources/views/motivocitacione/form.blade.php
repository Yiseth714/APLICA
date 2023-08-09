<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('id_motivo_citacion') }}
            {{ Form::text('id_motivo_citacion', $motivocitacione->id_motivo_citacion, ['class' => 'form-control' . ($errors->has('id_motivo_citacion') ? ' is-invalid' : ''), 'placeholder' => 'Id Motivo Citacion']) }}
            {!! $errors->first('id_motivo_citacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_reglamento') }}
            {{ Form::text('id_reglamento', $motivocitacione->id_reglamento, ['class' => 'form-control' . ($errors->has('id_reglamento') ? ' is-invalid' : ''), 'placeholder' => 'Id Reglamento']) }}
            {!! $errors->first('id_reglamento', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('es_falta') }}
            {{ Form::text('es_falta', $motivocitacione->es_falta, ['class' => 'form-control' . ($errors->has('es_falta') ? ' is-invalid' : ''), 'placeholder' => 'Es Falta']) }}
            {!! $errors->first('es_falta', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('solicitante') }}
            {{ Form::text('solicitante', $motivocitacione->solicitante, ['class' => 'form-control' . ($errors->has('solicitante') ? ' is-invalid' : ''), 'placeholder' => 'Solicitante']) }}
            {!! $errors->first('solicitante', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('justificacion') }}
            {{ Form::text('justificacion', $motivocitacione->justificacion, ['class' => 'form-control' . ($errors->has('justificacion') ? ' is-invalid' : ''), 'placeholder' => 'Justificacion']) }}
            {!! $errors->first('justificacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('prioridad') }}
            {{ Form::text('prioridad', $motivocitacione->prioridad, ['class' => 'form-control' . ($errors->has('prioridad') ? ' is-invalid' : ''), 'placeholder' => 'Prioridad']) }}
            {!! $errors->first('prioridad', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('usermod_at') }}
            {{ Form::text('usermod_at', $motivocitacione->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => 'Usermod At']) }}
            {!! $errors->first('usermod_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('status_at') }}
            {{ Form::text('status_at', $motivocitacione->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => 'Status At']) }}
            {!! $errors->first('status_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>