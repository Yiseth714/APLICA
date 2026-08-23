<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i class="fa fa-save"></i></button>
    
    <a class="btn btn-circle btn-success float-right mr-2" data-placement="left" title="Exportar PDF"
    href="{{ route('desercion.pdf', $deserciones->id_desercion) }}"><i class="fa fa-file-pdf-o"></i></a>
    @if (request('id_asistencia'))
        <input type="hidden" name="id_asistencia" value="{{ request('id_asistencia') }}">
        <a class="btn btn-circle btn-success float-right mr-2" data-placement="left" title="Regresar"
            href="{{ route('asistencias.edit', request('id_asistencia')) }}"><i class="fa fa-undo"></i></a>
    @else
        <a class="btn btn-circle btn-success float-right mr-2" data-placement="left" title="Regresar"
            href="{{ route('deserciones.index') }}"><i class="fa fa-undo"></i></a>
    @endif

</div>


{{-- CAMPO INVISIBLE PARA QUE PASE EL ID_ASISTENCIA --}}


<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Seguimiento aprendices</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Id</label>
            {{ Form::text('id_desercion', $deserciones->id_desercion, ['class' => 'form-control' . ($errors->has('id_desercion') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            {!! $errors->first('id_desercion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Aprendiz Vinculado</label>
            @if (request('id_asistencia'))
                {{ Form::text('id_usuario', $idUsuario, ['class' => 'form-control', 'readonly']) }}
            @else
                {{ Form::text('id_usuario', $deserciones->usuario->id_usuario . ' - ' . $deserciones->usuario->nombre . ' ' . $deserciones->usuario->apellido, ['class' => 'form-control', 'readonly']) }}
            @endif
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-12" style="font-weight: bold; color: #979b9b;">Situación de riesgo que presenta el aprendiz</label>
            <div class="col-md-12">
                {{ Form::textarea('situacion_riesgo', $deserciones->situacion_riesgo, ['class' => 'form-control' . ($errors->has('situacion_riesgo') ? ' is-invalid' : ''), 'placeholder' => 'Campo que diligencia el Instructor', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('situacion_riesgo', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-12" style="font-weight: bold; color: #979b9b;">Causa o causas que originan la situación de riesgo</label>
            <div class="col-md-12">
                {{ Form::textarea('causa_situacion_riesgo', $deserciones->causa_situacion_riesgo, ['class' => 'form-control' . ($errors->has('causa_situacion_riesgo') ? ' is-invalid' : ''), 'placeholder' => 'Campo que diligencia el Instructor', 'style' => 'width:100%; height:100px;']) }}
                {!! $errors->first('causa_situacion_riesgo', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label" style="font-weight: bold; color: #979b9b;">¿Escaló el caso según la ruta de atención establecida?</label>
            <div class="form-check">
                <label class="custom-control custom-radio">
                    <input id="escala_caso" name="escala_caso" type="radio" value="S"
                        {{ old('escala_caso') === 'S' || $deserciones->escala_caso === 'S' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">Si</span>
                </label>
                <label class="custom-control custom-radio">
                    <input id="escala_caso" name="escala_caso" type="radio" value="N"
                        {{ old('escala_caso') === 'N' || $deserciones->escala_caso === 'N' ? 'checked' : '' }}
                        class="custom-control-input">
                    <span class="custom-control-indicator"></span>
                    <span class="custom-control-description">No</span>
                </label>
                {!! $errors->first('escala_caso', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">¿A quien lo escaló?</label>
            {{ Form::text('persona_recibe_caso', $deserciones->persona_recibe_caso, ['class' => 'form-control' . ($errors->has('persona_recibe_caso') ? ' is-invalid' : ''), 'placeholder' => 'Campo que diligencia el Instructor']) }}
            {!! $errors->first('persona_recibe_caso', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-12" style="font-weight: bold; color: #979b9b;">En general que acciones de la ruta se adelantaron con el
                aprendiz</label>
            <div class="col-md-12">
                {{ Form::textarea('acciones_adelantadas', $deserciones->acciones_adelantadas, ['class' => 'form-control' . ($errors->has('acciones_adelantadas') ? ' is-invalid' : ''), 'placeholder' => 'Campo que diligencia Bienestar al aprendiz', 'style' => 'width:100%; height:100px;']) }}
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group row">
            <label class="control-label text-left col-md-12" style="font-weight: bold; color: #979b9b;">Estado del aprendiz en la formación al finalizar el
                trimestre</label>
            <div class="col-md-12">
                {{ Form::textarea('estado_aprendiz_final_trimestre', $deserciones->estado_aprendiz_final_trimestre, ['class' => 'form-control' . ($errors->has('estado_aprendiz_final_trimestre') ? ' is-invalid' : ''), 'placeholder' => 'Campo que diligencia Bienestar al aprendiz', 'style' => 'width:100%; height:100px;']) }}
            </div>
        </div>
    </div>


    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>

    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Creado</label>
            {{ Form::text('created_at', $deserciones->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $deserciones->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $deserciones->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $deserciones->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
</div>
