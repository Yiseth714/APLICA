<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('usuarios.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Gestión de usuarios registrados en el sistema</h6>

<div class="row">
    <!-- Row -->
    {{-- <div class="row p-t-20"> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Número de Identificación</label>
                @if(isset($usuario->id_usuario)) <!-- Verificamos si estamos en el formulario de edición -->
                    {{ Form::text('id_usuario', $usuario->id_usuario, ['class' => 'form-control', 'readonly' => 'readonly']) }}
                @else <!-- Si no, estamos en el formulario de creación y permitimos editar el campo -->
                    {{ Form::text('id_usuario', $usuario->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                @endif
        
                {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
        

        <div class="col-md-6">
            <div class="form-group">
                <label>Perfil / Rol</label>
                {{ Form::select('id_rol', $roles, $usuario->id_rol, ['class' => 'form-control' . ($errors->has('id_rol') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_rol', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    {{-- </div> --}}
    <!--row-->
    {{-- <div class="row p-t-20"> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Nombre</label>
                {{ Form::text('nombre', $usuario->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('nombre', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Apellidos</label>
                {{ Form::text('apellido', $usuario->apellido, ['class' => 'form-control' . ($errors->has('apellido') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('apellido', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    {{-- </div> --}}
    <!--row-->
    {{-- <div class="row p-t-20"> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Contacto</label>
                {{ Form::text('telefono', $usuario->telefono, ['class' => 'form-control' . ($errors->has('telefono') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('telefono', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Correo Electrónico</label>
                {{ Form::text('correo', $usuario->correo, ['class' => 'form-control' . ($errors->has('correo') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('correo', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    {{-- </div> --}}
    <!--row-->
    {{-- <div class="row p-t-20"> --}}
        <div class="col-md-12">
            <div class="form-group">
                <label>Dirección de Residencia</label>
                {{ Form::text('direccion', $usuario->direccion, ['class' => 'form-control' . ($errors->has('direccion') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('direccion', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    {{-- </div> --}}

    <!--/title table-->
    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>
    {{-- <div class="row"> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Creado</label>
                {{ Form::text('created_at', $usuario->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $usuario->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    {{-- </div> --}}
    <!--/row-->
    {{-- <div class="row"> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $usuario->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $usuario->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    {{-- </div> --}}

</div>
