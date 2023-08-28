<div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('id_visita') }}
            {{ Form::text('id_visita', $visita->id_visita, ['class' => 'form-control' . ($errors->has('id_visita') ? ' is-invalid' : ''), 'placeholder' => 'Id Visita']) }}
            {!! $errors->first('id_visita', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('id_detalle_practica') }}
            {{ Form::text('id_detalle_practica', $visita->id_detalle_practica, ['class' => 'form-control' . ($errors->has('id_detalle_practica') ? ' is-invalid' : ''), 'placeholder' => 'Id Detalle Practica']) }}
            {!! $errors->first('id_detalle_practica', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('fecha') }}
            {{ Form::text('fecha', $visita->fecha, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => 'Fecha']) }}
            {!! $errors->first('fecha', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('atendido') }}
            {{ Form::text('atendido', $visita->atendido, ['class' => 'form-control' . ($errors->has('atendido') ? ' is-invalid' : ''), 'placeholder' => 'Atendido']) }}
            {!! $errors->first('atendido', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('observaciones') }}
            {{ Form::text('observaciones', $visita->observaciones, ['class' => 'form-control' . ($errors->has('observaciones') ? ' is-invalid' : ''), 'placeholder' => 'Observaciones']) }}
            {!! $errors->first('observaciones', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('usermod_at') }}
            {{ Form::text('usermod_at', $visita->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => 'Usermod At']) }}
            {!! $errors->first('usermod_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('status_at') }}
            {{ Form::text('status_at', $visita->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => 'Status At']) }}
            {!! $errors->first('status_at', '<div class="invalid-feedback">:message</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>