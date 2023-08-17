<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('rolpermisos.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Configuración de accesos y permsios del sistema</h6>

<div class="row">
    <!-- Row -->
    {{-- <div class="row p-t-20"> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Registro</label>
                {{ Form::text('id', $rolpermiso->id, ['class' => 'form-control' . ($errors->has('id') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>

        {{-- </div> --}}
        <!--row-->
        {{-- <div class="row p-t-20"> --}}
            <div class="col-md-6">
                <div class="form-group">
                    <label>Perfil / Rol</label>
                    {{ Form::select('id_rol', $roles, $rolpermiso->id_rol, ['class' => 'form-control' . ($errors->has('id_rol') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                    {!! $errors->first('id_rol', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label>Permiso</label>
                    {{ Form::select('id_permiso', $permisos, $rolpermiso->id_permiso, ['class' => 'form-control' . ($errors->has('id_permiso') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                    {!! $errors->first('id_permiso', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                </div>
            </div> 
            {{-- </div> --}}
            
            <div class="col-md-6">
                <div class="form-group">
                    <label></label>
                </div>
            </div>

    <!--/title table-->
    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>
    {{-- <div class="row"> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Creado</label>
                {{ Form::text('created_at', $rolpermiso->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $rolpermiso->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    {{-- </div> --}}
    <!--/row-->
    {{-- <div class="row"> --}}
        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $rolpermiso->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $rolpermiso->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    {{-- </div> --}}
</div>

