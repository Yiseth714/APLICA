@extends('layouts.app')


@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Gestión de Usuarios</strong></li>
            <li class="breadcrumb-item active"><strong>Observador</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="float-right">
                    <a href="{{ route('users.viewer') }}" class="btn btn-circle btn-success float-right"
                        data-placement="left" title="Crear nueva cuenta"><i class="fa fa-fw fa-search"></i></a>
                </div>
                <h4 class="card-title"><b>OBSERVADOR GENERAL</b></h4>
                <h6 class="card-subtitle">Listado de observaciones registradas</h6>
                <div class="row">
                    <!-- Row -->
                    <div class="col-md-6">
                        <div class="form-group">
                          
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label">Fecha Inicio</label>
                            {{ Form::date('finicio', $users->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy']) }}
                            {!! $errors->first('finicio', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label">Fecha Fin</label>
                            {{ Form::date('ffin',$users->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy']) }}
                            {!! $errors->first('ffin', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                        </div>
                    </div>
                </div>
                <div class="table-responsive m-t-40 pb-2">
                    <table id="example23" class="display nowrap table-hover table-striped table-bordered" cellspacing="0" width="100%">
                        <thead class="thead">
                            <tr>
                                <th><b>No</b></th>
                                <th><b>Id Usuario</b></th>
                                <th><b>Nombres</b></th>
                                <th><b>Apellidos</b></th>
                                <th><b>Fecha</b></th>
                                <th><b>Ambiente</b></th>
                                <th><b>Observacion</b></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $i= 0;
                            @endphp
                            @foreach ($data_note as $data)
                                <tr>
                                    <td>{{ ++$i }}</td>
                                    <td>{{ $data->id_usuario }}</td>
                                    <td>{{ $data->user_name }}</td>
                                    <td>{{ $data->user_apel }}</td>
                                    <td>{{ $data->fecha_hora }}</td>
                                    <td>{{ $data->id_ambiente }}</td>
                                    <td>{{ $data->nota }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

