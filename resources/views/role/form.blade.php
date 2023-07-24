<div class="float-right">
    <button type="submit" class="btn btn-circle btn-info float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('roles.index') }}" class="btn btn-circle btn-info float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Roles y perfiles de usuario</h6>

<div class="row">
    <!-- Row -->
    <div class="row p-t-20">
        <div class="col-md-6">
            <div class="form-group">
                <label>Registro Rol</label>
                {{ Form::text('id_rol', $role->id_rol, ['class' => 'form-control' . ($errors->has('id_rol') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Nombre</label>
                {{ Form::text('nombre', $role->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('nombre', '<div class="invalid-feedback">El nombre es requerido</div>') !!}
            </div>
        </div>
    </div>
    <!--row-->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group row">
                <label>Descripción</label>
                <div class="col-md-12">
                    {{ Form::textarea('descripcion', $role->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => '', 'style' => 'width:100%; height:100px;']) }}
                    {!! $errors->first('descripcion', '<div class="invalid-feedback">La descripción es requerida</div>') !!}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Estado <span style="color: red; font-weight: bold;">(A - Activo) / (B -
                        Baja-Inactivo)</span></label>
                {{ Form::text('status_at', $role->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('status_at', '<div class="invalid-feedback">El estado es requerido</div>') !!}
            </div>
        </div>
    </div>

    <!--/title table-->
    <div class="card-header bg-info">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Creado</label>
                {{ Form::text('created_at', $role->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $role->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>
    <!--/row-->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $role->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

    </div>

</div>
