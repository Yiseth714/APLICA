<div class="float-right">
    <button type="submit" class="btn btn-circle btn-info float-right mr-2" title="Guardar"><i class="fa fa-save"></i></button>
    <a href="{{ route('asistencias.index') }}" class="btn btn-circle btn-info float-right mr-2"  data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
</div>        
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Registro de asistencia a los programas académicos</h6>

<div class="row">
    <!-- Row -->               
    <div class="row p-t-20">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label">Registro</label>
                {{ Form::text('id_asistencia', $asistencia->id_asistencia, ['class' => 'form-control' . ($errors->has('id_asistencia') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}    
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label">Ficha</label>
                {{ Form::text('id_ficha_academica', $asistencia->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('id_ficha_academica', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <!--/row-->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label">Instructor</label>
                {{ Form::text('instructor', $asistencia->instructor, ['class' => 'form-control' . ($errors->has('instructor') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('instructor', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label">Fecha</label>
                {{ Form::date('fecha', $asistencia->fecha, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy']) }}
                {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
    <!--/row-->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="control-label">Ambiente</label>
                {{ Form::text('ambiente', $asistencia->ambiente, ['class' => 'form-control' . ($errors->has('ambiente') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>    
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Hora Inicio</label>
                {{ Form::text('hinicio', $asistencia->hinicio, ['class' => 'form-control' . ($errors->has('hinicio') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('hinicio', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="control-label">Hora Fin</label>
                {{ Form::text('hfin', $asistencia->hfin, ['class' => 'form-control' . ($errors->has('hfin') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('hfin', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
            </div>
        </div>
    </div>
       
    <!--/title table-->
    <hr>
    <h4>Listado de usuarios asistentes prueba</h4>
    <div class="table-responsive">
        <div class="demo-checkbox">
        <table class="table color-table info-table" >
            <thead>
                <tr>
                    <th>#</th>
                    <th>Rol</th>
                    <th>Asistente</th>
                    <th>Participó</th>
                    <th>Retardo</th>
                    <th>Excusa</th>
                    <th>Faltó</th>
                </tr>
            </thead>
            <tbody >
                @foreach ($data_group as $data)
                    <tr>
                        <td>1</td>
                        <td>{{ $data->rol_name }}</td>
                        <td>{{ $data->user_name }} {{$data->user_apel}}</td>
                        <td><input type="checkbox" id="md_checkbox_p_12345" onclick="validarCheck('12345', 'p');" class="chk-col-teal" /><label for="md_checkbox_p_12345"></td>
                        <td><input type="checkbox" id="md_checkbox_r_12345" onclick="validarCheck('12345', 'r');" class="chk-col-light-blue" /><label for="md_checkbox_r_12345"></td>
                        <td><input type="checkbox" id="md_checkbox_e_12345" onclick="validarCheck('12345', 'e');" class="chk-col-orange" /><label for="md_checkbox_e_12345"></label></td>
                        <td><input type="checkbox" id="md_checkbox_f_12345" onclick="validarCheck('12345', 'f');" class="chk-col-red" /><label for="md_checkbox_f_12345"></label></td>
                    </tr>
                @endforeach               
            </tbody>
        </table>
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
                {{ Form::text('created_at', $asistencia->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $asistencia->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>
    <!--/row-->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $asistencia->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $asistencia->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>


</div>