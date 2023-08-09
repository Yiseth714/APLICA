<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('id_comite') }}
            {{ Form::text('id_comite', $comite->id_comite, ['class' => 'form-control' . ($errors->has('id_comite') ? ' is-invalid' : ''), 'placeholder' => 'Id Comite']) }}
            {!! $errors->first('id_comite', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('finicio') }}
            {{ Form::text('finicio', $comite->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => 'Finicio']) }}
            {!! $errors->first('finicio', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('ffin') }}
            {{ Form::text('ffin', $comite->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => 'Ffin']) }}
            {!! $errors->first('ffin', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('descargos') }}
            {{ Form::text('descargos', $comite->descargos, ['class' => 'form-control' . ($errors->has('descargos') ? ' is-invalid' : ''), 'placeholder' => 'Descargos']) }}
            {!! $errors->first('descargos', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_tipo_decision') }}
            {{ Form::text('id_tipo_decision', $comite->id_tipo_decision, ['class' => 'form-control' . ($errors->has('id_tipo_decision') ? ' is-invalid' : ''), 'placeholder' => 'Id Tipo Decision']) }}
            {!! $errors->first('id_tipo_decision', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('decision') }}
            {{ Form::text('decision', $comite->decision, ['class' => 'form-control' . ($errors->has('decision') ? ' is-invalid' : ''), 'placeholder' => 'Decision']) }}
            {!! $errors->first('decision', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('apelacion') }}
            {{ Form::text('apelacion', $comite->apelacion, ['class' => 'form-control' . ($errors->has('apelacion') ? ' is-invalid' : ''), 'placeholder' => 'Apelacion']) }}
            {!! $errors->first('apelacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_estado_comite') }}
            {{ Form::text('id_estado_comite', $comite->id_estado_comite, ['class' => 'form-control' . ($errors->has('id_estado_comite') ? ' is-invalid' : ''), 'placeholder' => 'Id Estado Comite']) }}
            {!! $errors->first('id_estado_comite', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_motivo_citacion') }}
            {{ Form::text('id_motivo_citacion', $comite->id_motivo_citacion, ['class' => 'form-control' . ($errors->has('id_motivo_citacion') ? ' is-invalid' : ''), 'placeholder' => 'Id Motivo Citacion']) }}
            {!! $errors->first('id_motivo_citacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('usermod_at') }}
            {{ Form::text('usermod_at', $comite->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => 'Usermod At']) }}
            {!! $errors->first('usermod_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('status_at') }}
            {{ Form::text('status_at', $comite->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => 'Status At']) }}
            {!! $errors->first('status_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>