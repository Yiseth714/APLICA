@extends('layouts.app')

@php
    $filtro = 'Detalle_Asignacion';
@endphp

@php
    $status_at = 'Detalle_Asignacion';
@endphp

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Ambientes</strong></li>
                <li class="breadcrumb-item"><strong>Detalle de asignacion</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('detalle_asignacion_ambientes.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear novedad de asignacion"><i
                                class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE NOVEDAD DE ASIGNACION</b></h4>
                    <h6 class="card-subtitle">Registro de novedad de asignacion</h6>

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
                        <table id="example23" class="display nowrap table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align:center;"><b>Id</b></th>
                                    <th><b>Id de asignacion</b></th>
                                    <th><b>Numero de placa</b></th>
                                    <th><b>verificacion</b></th>
                                    <th><b>Tipo de Novedad</b></th>
                                    <th><b>Novedad</b></th>
                                    <th><b>Solucionado</b></th>
                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detalle_asignaciones as $detalle_asignacione)
                                    <tr>
                                        <td style="text-align:center;">{{ detalle_asignaciones->id_detalle_asignacion }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ detalle_asignaciones->asignacion_ambientes->id_asignacion_ambiente }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ detalle_asignaciones->inventario->id_numero_placa }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ detalle_asignaciones->verificacion }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ detalle_asignaciones->tipo_nov_ambientes->id_tipo_novedad }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ detalle_asignaciones->novedad }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ detalle_asignaciones->solucionado }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                            <div style="text-align:right">
                                                <a
                                                    href="{{ route('detalle_asignacion_ambientes.show', detalle_asignaciones->id_detalle_asignacion) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a
                                                    href="{{ route('detalle_asignacion_ambientes.edit', detalle_asignaciones->id_detalle_asignacion) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusDetalleAsig', {{ detalle_asignaciones->id_detalle_asignacion }})"><i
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
