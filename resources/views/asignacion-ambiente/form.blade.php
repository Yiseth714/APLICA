<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('id_asignacion_ambiente') }}
            {{ Form::text('id_asignacion_ambiente', $asignacionAmbiente->id_asignacion_ambiente, ['class' => 'form-control' . ($errors->has('id_asignacion_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Id Asignacion Ambiente']) }}
            {!! $errors->first('id_asignacion_ambiente', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('fingreso') }}
            {{ Form::text('fingreso', $asignacionAmbiente->fingreso, ['class' => 'form-control' . ($errors->has('fingreso') ? ' is-invalid' : ''), 'placeholder' => 'Fingreso']) }}
            {!! $errors->first('fingreso', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('fentrega') }}
            {{ Form::text('fentrega', $asignacionAmbiente->fentrega, ['class' => 'form-control' . ($errors->has('fentrega') ? ' is-invalid' : ''), 'placeholder' => 'Fentrega']) }}
            {!! $errors->first('fentrega', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('solicitante') }}
            {{ Form::text('solicitante', $asignacionAmbiente->solicitante, ['class' => 'form-control' . ($errors->has('solicitante') ? ' is-invalid' : ''), 'placeholder' => 'Solicitante']) }}
            {!! $errors->first('solicitante', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_ambiente') }}
            {{ Form::text('id_ambiente', $asignacionAmbiente->id_ambiente, ['class' => 'form-control' . ($errors->has('id_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Id Ambiente']) }}
            {!! $errors->first('id_ambiente', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_ficha_academica') }}
            {{ Form::text('id_ficha_academica', $asignacionAmbiente->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => 'Id Ficha Academica']) }}
            {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('usermod_at') }}
            {{ Form::text('usermod_at', $asignacionAmbiente->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => 'Usermod At']) }}
            {!! $errors->first('usermod_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('status_at') }}
            {{ Form::text('status_at', $asignacionAmbiente->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => 'Status At']) }}
            {!! $errors->first('status_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>