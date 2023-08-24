<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('id_ambiente') }}
            {{ Form::text('id_ambiente', $ambiente->id_ambiente, ['class' => 'form-control' . ($errors->has('id_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Id Ambiente']) }}
            {!! $errors->first('id_ambiente', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('nombre') }}
            {{ Form::text('nombre', $ambiente->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => 'Nombre']) }}
            {!! $errors->first('nombre', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('descripcion') }}
            {{ Form::text('descripcion', $ambiente->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => 'Descripcion']) }}
            {!! $errors->first('descripcion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('localizacion') }}
            {{ Form::text('localizacion', $ambiente->localizacion, ['class' => 'form-control' . ($errors->has('localizacion') ? ' is-invalid' : ''), 'placeholder' => 'Localizacion']) }}
            {!! $errors->first('localizacion', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_tipo_ambiente') }}
            {{ Form::text('id_tipo_ambiente', $ambiente->id_tipo_ambiente, ['class' => 'form-control' . ($errors->has('id_tipo_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Id Tipo Ambiente']) }}
            {!! $errors->first('id_tipo_ambiente', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_estado_ambiente') }}
            {{ Form::text('id_estado_ambiente', $ambiente->id_estado_ambiente, ['class' => 'form-control' . ($errors->has('id_estado_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Id Estado Ambiente']) }}
            {!! $errors->first('id_estado_ambiente', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('usermod_at') }}
            {{ Form::text('usermod_at', $ambiente->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => 'Usermod At']) }}
            {!! $errors->first('usermod_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('status_at') }}
            {{ Form::text('status_at', $ambiente->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => 'Status At']) }}
            {!! $errors->first('status_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>