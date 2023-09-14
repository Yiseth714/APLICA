@extends('layouts.app')

@php
    $filtro = 'Comites';
@endphp

@php
    $status_at = 'Comites';
@endphp

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Comité Organizador</strong></li>
                <li class="breadcrumb-item active"><strong>Comité</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('comites.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nuevo comité"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO COMITES DE EVALUACIÓN Y SEGUIMIENTO</b></h4>
                    <h6 class="card-subtitle">Módulo para el desarrollo del comité</h6>

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success" id="success-message">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <script>
                        setTimeout(function() {
                            document.querySelectorAll('.alert.alert-success').forEach(function(element) {
                                element.style.display = 'none';
                            });
                        }, 5000);
                    </script>

                    <div class="table-responsive m-t-40 pb-2">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th><b>Id Comité</b></th>
                                    <th><b>Inicio</b></th>
                                    <th><b>Fin</b></th>
                                    <th><b>Descargos</b></th>
                                    <th><b>Id Tipo Decisión</b></th>
                                    <th><b>Decisión</b></th>
                                    <th><b>Apelación</b></th>
                                    <th><b>Id Estado Comité</b></th>
                                    <th><b>Id Motivo Citación</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($comites as $comite)
                                    <tr>
                                        <td>{{ $comite->id_comite }}</td>
                                        <td>{{ $comite->finicio }}</td>
                                        <td>{{ $comite->ffin }}</td>
                                        <td>{{ $comite->descargos }}</td>
                                        <td>{{ $comite->id_tipo_decision }}</td>
                                        <td>{{ $comite->decision }}</td>
                                        <td>{{ $comite->apelacion }}</td>
                                        <td>{{ $comite->id_estado_comite }}</td>
                                        <td>{{ $comite->id_motivo_citacion }}</td>
                                        <td>{{ $comite->usermod_at }}</td>
                                        <td>{{ $comite->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>

                                        <td>
                                            <div style="text-align:center">
                                                <a href="{{ route('comites.show', $comite->id_comite) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('comites.edit', $comite->id_comite) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusComi', {{ $comite->id_comite }})"><i
                                                        class="fa fa-fw fa-trash"
                                                        style="font-size:20px;color:#C14061;"></i></a>
                                            </div>
                                        </td>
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
