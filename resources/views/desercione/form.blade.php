<div class="modal-body">
    <div class="row">

        <div class="modal-header">
            <h2><strong>Diligencie el siguiente formulario</strong></h2>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
        </div>
        <hr>

        <div class="col-md-6">
            <div class="form-group">
                <label>Id Ruta Deserción</label>
                {{ Form::text('id_desercion', $deserciones->id_desercion, ['class' => 'form-control' . ($errors->has('id_desercion') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                {!! $errors->first('id_desercion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
       
        <div class="card-header bg-success">
            <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
        </div>
        <hr>

        <div class="col-md-6">
            <div class="form-group">
                <label>Creado</label>
                {{ Form::text('created_at', $desercione->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $desercione->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $desercione->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $desercione->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal" title="Volver">Volver</button>
            <button type="submit" class="btn btn-info" title="Guardar">Guardar</button>
        </div>
    </div>
</div>
