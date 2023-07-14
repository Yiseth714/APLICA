<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('Id') }}
            {{ Form::text('id_grupo', $grupo->id_grupo, ['class' => 'form-control' . ($errors->has('id_grupo') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_grupo', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('Ficha') }}
            {{ Form::text('id_ficha_academica', $grupo->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('Usuario') }}
            {{ Form::text('id_usuario', $grupo->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_usuario', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('Modificado') }}
            {{ Form::text('usermod_at', $grupo->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('usermod_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('Estado') }}
            {{ Form::text('status_at', $grupo->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('status_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Aceptar') }}</button>
    </div>
</div>