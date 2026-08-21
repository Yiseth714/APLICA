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

                <form name="viewer" id="viewer" method="POST" action="{{ route('users.viewer1') }}" role="form">
            
                <div class="float-right">
                    <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar"><i
                        class="fa fa-search"></i></button>
                    <a href="{{ route('users.viewer1') }}" class="btn btn-circle btn-success float-right mr-2"
                        data-placement="left" title="Limpiar"><i class="fa fa-fw fa-undo"></i></a>
                    <a href="{{ route('users.viewer') }}" class="btn btn-circle btn-danger float-right mr-2"
                        data-placement="left" title="Inicializar Periodo"><i class="fa fa-fw fa-power-off"></i></a>
                </div>
                <h4 class="card-title"><b>OBSERVADOR GENERAL</b></h4>
                <h6 class="card-subtitle">Listado de observaciones registradas</h6>
                
                @csrf
                <div class="row">
                    <!-- Row -->
                    <div class="col-md-6">
                        <div class="form-group">
                          
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label">Desde</label>
                            {{ Form::date('finicio', $finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy', 'id' => 'finicio']) }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="control-label">Hasta</label>
                            {{ Form::date('ffin',$ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy', 'id' => 'ffin']) }}
                        </div>
                    </div>
                </div>
                </form>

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

