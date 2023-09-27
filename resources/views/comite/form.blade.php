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
            <label>Id</label>
            {{ Form::text('id_comite', $comite->id_comite, ['class' => 'form-control' . ($errors->has('id_comite') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            {!! $errors->first('id_comite', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado Comité</label>
            <input type="text" class="form-control" value="{{ $estadocomites[$comite->id_estado_comite] }}" readonly>
            {{ Form::hidden('id_estado_comite', $comite->id_estado_comite) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Instructor Solicitante</label>
            @if ($isCreating)
                {{ Form::select('id_motivo_citacion', $motivocitaciones, null, ['class' => 'form-control' . ($errors->has('id_motivo_citacion') ? ' is-invalid' : ''), 'placeholder' => 'Seleccione un solicitante']) }}
            @else
                <input type="text" class="form-control" value="{{ $motivocitaciones[$comite->id_motivo_citacion] }}"
                    readonly>
                {{ Form::hidden('id_motivo_citacion', $comite->id_motivo_citacion) }}
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Aprendiz Vinculado</label>
            <input type="text" class="form-control" value="{{ $comite->motivocitaciones->id_usuario }} - {{ $comite->motivocitaciones->usuarios->nombre }} {{ $comite->motivocitaciones->usuarios->apellido }}" readonly>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Fecha Inicio</label>
            {{ Form::date('finicio', $comite->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('finicio', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="control-label">Hora Inicio</label>
            {{ Form::text('hora', $comite->hora, ['class' => 'form-control' . ($errors->has('hora') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('hora', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Decisión Comité</label>
            {{ Form::select('id_tipo_decision', $tipodecisiones, $comite->id_tipo_decision, ['class' => 'form-control' . ($errors->has('id_tipo_decision') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_tipo_decision', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3">Reglamento</label>
            <div class="col-md-12">
                {{ Form::textarea('reglamento', $comite->reglamento, ['class' => 'form-control' . ($errors->has('reglamento') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar los apartados del reglamento', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('reglamento', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3">Descargos</label>
            <div class="col-md-12">
                {{ Form::textarea('descargos', $comite->descargos, ['class' => 'form-control' . ($errors->has('descargos') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar los descargos fijados en el comité', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('descargos', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3">Decisiones a llevar a cabo</label>
            <div class="col-md-12">
                {{ Form::textarea('decision', $comite->decision, ['class' => 'form-control' . ($errors->has('decision') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar la decisión que se ha tomado en el comité', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('decision', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-3">Apelación</label>
            <div class="col-md-12">
                {{ Form::textarea('apelacion', $comite->apelacion, ['class' => 'form-control' . ($errors->has('apelacion') ? ' is-invalid' : ''), 'placeholder' => 'Campo utilizado para ingresar una apelación de ser necesario', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('apelacion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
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

    <script>
        $(document).ready(function() {
            $('#id_motivo_citacion').change(function() {
                var idMotivoCitacion = $(this).val();

                // Realiza una solicitud AJAX para obtener el id_usuario correspondiente al id_motivo_citacion
                $.ajax({
                    url: '/obtenerUsuarioPorMotivo/' + idMotivoCitacion,
                    type: 'GET',
                    success: function(data) {
                        // Llena el campo id_usuario con el valor obtenido
                        $('#id_usuario').val(data.id_usuario);
                    },
                    error: function() {
                        console.log('Error al obtener el id_usuario por motivo de citación.');
                    }
                });
            });
        });
    </script>
</div>
