<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('permisos.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Permisos de acceso y gestión de datos</h6>
<hr><br>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Registro</label>
            {{ Form::text('id_permiso', $permiso->id_permiso, ['class' => 'form-control' . ($errors->has('id_permiso') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label></label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Perfil / Rol</label>
            {{ Form::select('id_rol', $roles ,$permiso->id_rol, ['class' => 'form-control' . ($errors->has('id_rol') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_rol', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Módulo del Sistema</label>
            {{ Form::select('id_modulo', $modulos, $permiso->id_modulo, ['id'=>'id_modulo','class' => 'form-control' . ($errors->has('id_modulo') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('id_modulo', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    

    <div style="overflow-x:auto;">
        <table style="width:100%;">
            <tr>
            <h4 class="card-title"><b>FORMULARIOS ASOCIADOS</b></h4>
            <h6 class="card-subtitle">Seleccione los formularios que tienen acceso para el rol y módulo indicado </h6>
            </tr>
        </table>
        <hr>
    </div>

    <div class="col-md-12">
    <table class="table table-light">
                <thead>
                    <tr>
                        <th>Funcionalidad</th>
                        <th>Lectura</th>
                    </tr>
                </thead>
                <tbody>
        @foreach ($formularios as $data)
            @php
                $chk = 'md_checkbox_' . $data->id_formulario;
                $chk_r = 'md_checkbox_read_' . $data->id_formulario;
            @endphp
            
                    <tr>
                        <td>
                        <div class="col-md-12">
                <div class="form-group">
                    <input type="checkbox" id="{{ $chk }}" class="chk-col-light-blue" Onclick="" /><label
                        for="{{ $chk }}">{{ $data->nombre }}</label>
                </div>
                </div>
                        </td>
                        <td>
                        <div class="col-md-12">
                <div class="form-group">
                    <input type="checkbox" id="{{ $chk_r }}" class="chk-col-light-blue" Onclick="" /><label
                        for="{{ $chk_r }}"></label>
                </div>
                </div>
                        </td>
                    </tr>
                
        @endforeach
        </tbody>
            </table>
    </div>



    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>

    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Creado</label>
            {{ Form::text('created_at', $permiso->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
            {{ Form::text('updated_at', $permiso->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Modificado</label>
            {{ Form::text('usermod_at', $permiso->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label style="font-weight: bold; color: #979b9b;">Estado</label>
            {{ Form::text('status_at', $permiso->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
</div>
