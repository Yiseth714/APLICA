@extends('layouts.app')

@php
    $filtro = 'Solicitudes';
@endphp

@php
    $status_at = 'Solicitudes';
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
                <li class="breadcrumb-item active"><strong>Solicitud</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('motivocitaciones.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva solicitud"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE SOLICITUD DE COMITÉS</b></h4>
                    <h6 class="card-subtitle">Información de la solicitud del comité</h6>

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

                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Id Motivo Citacion</th>
                                    <th>Es Falta</th>
                                    <th>Apartado Reglamento</th>
                                    <th>Solicitante</th>
                                    <th>Justificacion</th>
                                    <th>Prioridad</th>
                                    <th>Modificado</th>
                                    <th>Estado</th>

                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($motivocitaciones as $motivocitacione)
                                    <tr>

                                        <td>{{ $motivocitacione->id_motivo_citacion }}</td>
                                        <td>{{ $motivocitacione->es_falta }}</td>
                                        <td>{{ $motivocitacione->reglamento }}</td>
                                        <td>{{ $motivocitacione->solicitante }}</td>
                                        <td>{{ $motivocitacione->justificacion }}</td>
                                        <td>{{ $motivocitacione->prioridad }}</td>
                                        <td>{{ $motivocitacione->usermod_at }}</td>
                                        <td>{{ $motivocitacione->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>
                                        <td>
                                            <div style="text-align:right">
                                                <a href="{{ route('motivocitaciones.show', $motivocitacione->id_motivo_citacion) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('motivocitaciones.edit', $motivocitacione->id_motivo_citacion) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusMoci', {{ $motivocitacione->id_motivo_citacion }})"><i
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
