<div class="float-right">
    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
            class="fa fa-save"></i></button>
    <a href="{{ route('asignacion_ambientes.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left"><i
            class="fa fa-undo"></i></a>

</div>
<h4 class="card-title"><b>{{ $titulo }}</b></h4>
<h6 class="card-subtitle">Asignacion de Ambientes</h6>

<div class="row">
    <!-- Row -->
    {{-- < class="row p-t-20"> --}}
    <div class="col-md-6">
        <div class="form-group">
            <label>Codigo de Asignacion</label>
            {{ Form::text('id_asignacion_ambiente', $asignacion_ambientes->id_asignacion_ambiente, ['class' => 'form-control' . ($errors->has('id_asignacion_ambiente') ? ' is-invalid' : ''), 'placeholder' => '']) }}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Fecha de ingreso</label>
            {{ Form::date('fingreso', $asignacion_ambientes->fingreso, ['class' => 'form-control' . ($errors->has('fingreso') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('fingreso', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label>Fecha de entrega</label>
            {{ Form::date('fentrega', $asignacion_ambientes->fentrega, ['class' => 'form-control' . ($errors->has('fentrega') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            {!! $errors->first('fingreso', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Solicitante</label>
            {{ Form::select('id_usuario', $usuarios, $asignacion_ambientes->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Usuario']) }}
            {!! $errors->first('id_usuario', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Ambiente</label>
            {{ Form::select('id_ambiente', $ambientes, $asignacion_ambientes->id_ambiente, ['class' => 'form-control' . ($errors->has('id_ambiente') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Ambiente']) }}
            {!! $errors->first('id_ambiente', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
        </div>
    </div>


    <div class="col-md-6">
        <div class="form-group">
            <label class="control-label">Ficha</label>
            {{ Form::select('id_ficha_academica ', $fichaacademicas, $asignacion_ambientes->id_fichaacademica, ['class' => 'form-control' . ($errors->has('id_ficha_academica ') ? ' is-invalid' : ''), 'placeholder' => 'Seleccionar Ficha academica']) }}
            {!! $errors->first('id_ficha_academica ', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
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
            {{ Form::text('created_at', $asignacion_ambientes->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Actualizado</label>
            {{ Form::text('updated_at', $asignacion_ambientes->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
        </div>
    </div>
    {{-- </div> --}}
    <!--/row-->
    {{-- <div class="row"> --}}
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
    {{-- </div> --}}
</div>
