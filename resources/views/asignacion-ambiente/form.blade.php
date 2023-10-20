<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('asignacion_ambientes.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"
        title="Regresar"><i class="fa fa-undo"></i></a>

</div>

<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Asignación de Ambientes</h6>
<hr>

<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label>Código de Asignación</label>
            {{ Form::text('id_asignacion_ambiente', $asignacion_ambientes->id_asignacion_ambiente, ['class' => 'form-control' . ($errors->has('id_asignacion_ambiente') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Fecha</label>
            {{ Form::date('fecha', $asignacion_ambientes->fecha, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="control-label">Hora de ingreso</label>
            {{ Form::text('horaI', $asignacion_ambientes->horaI, ['class' => 'form-control' . ($errors->has('horaI') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('horaI', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="control-label">Hora de salida</label>
            {{ Form::text('horaS', $asignacion_ambientes->horaS, ['class' => 'form-control' . ($errors->has('horaS') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('horaS', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Solicitante</label>
            {{ Form::select('solicitante', $usuarios, $asignacion_ambientes->solicitante, ['class' => 'form-control' . ($errors->has('solicitante') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Usuario']) }}
            {!! $errors->first('solicitante', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Ambiente</label>
            {{ Form::select('id_ambiente', $ambientes, $asignacion_ambientes->id_ambiente, ['class' => 'form-control' . ($errors->has('id_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Ambiente']) }}
            {!! $errors->first('id_ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>
    @php
        if (count($inventariosCant) != 0) {
    @endphp
    <hr>
    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">INVENTARIO DEL AMBIENTE POR CANTIDADES</h4>
    </div>
    <hr>

    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
        <table id="example2" class="display nowrap table-hover table table-striped table-sm" cellspacing="0" width="95%">
            <thead>
                <tr class="header-row">
                    <th style="text-align:center;">
                    <th><b>Nombre</b></th>
                    <th><b>Cantidad</b></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventariosCant as $inventario)
                    <tr>
                        <td style="text-align:center;">{{ $inventario->id_numero_placa }}</td>
                        <td>{{ $inventario->nombre }}</td>
                        <td>{{ $inventario->cantidad}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @php
        }
        if (count($inventarios) != 0) {
    @endphp
        <!-- formulario para reflejar el inventario del ambiente-->
    <div>
        <h4></h4>
    </div>
    <hr>
    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">INVENTARIO DEL AMBIENTE DETALLADO</h4>
    </div>
    <hr>

    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
        <table id="example2" class="display nowrap table-hover table table-striped table-sm" cellspacing="0" width="95%">
            <thead>
                <tr class="header-row">
                    <th style="text-align:center;"><b>Número de placa</b></th>
                    <th><b>Nombre</b></th>
                    <th style="text-align:center;"><b>Acciones</b></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventarios as $inventario)
                    <tr>
                        <td style="text-align:center;">{{ $inventario->id_numero_placa }}</td>
                        <td>{{ $inventario->nombre }}</td>
                        <td>
                        <a href="{{ route('detalle_asignacion_ambientes.create', ['id_asignacion_ambiente' => $asignacion_ambientes->id_asignacion_ambiente, 'id_numero_placa'=>$inventario->id_numero_placa]) }}" class="btn btn-primary">Novedad</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @php
        }
    @endphp

    <div class="card-header bg-success">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>

    <div class="col-md-6">
        <div class="form-group">
            <label>Creado</label>
            {{ Form::text('created_at', $asignacion_ambientes->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Actualizado</label>
            {{ Form::text('updated_at', $asignacion_ambientes->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Modificado</label>
            {{ Form::text('usermod_at', $asignacion_ambientes->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Estado</label>
            {{ Form::text('status_at', $asignacion_ambientes->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
</div>
