<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('tiponovedades.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Campos para la edición y creación de un tipo de novedad</h6>

<div class="row">
    <!-- Row -->
    <div class="row p-t-20">
        <div class="col-md-6">
            <div class="form-group">
                <label>Id Tipo Novedad</label>
                {{ Form::text('id_tipo_novedad', $tiponovedade->id_tipo_novedad, ['class' => 'form-control' . ($errors->has('id_tipo_novedad') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Nombre</label>
                {{ Form::text('nombre', $tiponovedade->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('nombre', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>

    <div class="row p-t-20">
        <div class="col-md-6">
            <div class="form-group">
                <label>Descripción</label>
                {{ Form::text('descripcion', $tiponovedade->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('descripcion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>

    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Creado</label>
                {{ Form::text('created_at', $tiponovedade->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $tiponovedade->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>
    <!--/row-->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $tiponovedade->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $tiponovedade->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>



</div>







{{-- <div class="box box-info padding-1">
    <div class="box-body">
        
        <div class="form-group">
            {{ Form::label('Id') }}
            {{ Form::text('id_tipo_novedad', $tiponovedade->id_tipo_novedad, ['class' => 'form-control' . ($errors->has('id_tipo_novedad') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_tipo_novedad', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('Nombre') }}
            {{ Form::text('nombre', $tiponovedade->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('nombre', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('Descripción') }}
            {{ Form::text('descripcion', $tiponovedade->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('descripcion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('Modificado') }}
            {{ Form::text('usermod_at', $tiponovedade->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('usermod_at', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
        <div class="form-group">
            {{ Form::label('Estado') }}
            {{ Form::text('status_at', $tiponovedade->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('status_at', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>

    </div>
    <div class="box-footer mt20">
        <button type="submit" class="btn btn-primary">{{ __('Aceptar') }}</button>
    </div>
</div> --}}
