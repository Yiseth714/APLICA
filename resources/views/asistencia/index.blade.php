@extends('layouts.app')

@php
    $filtro = 'Asistencias';
@endphp

@php
    $status_at = 'Asistencias';
@endphp


@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Asistencia</strong></li>
                <li class="breadcrumb-item active"><strong>Asistencia</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('asistencias.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva asistencia"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE ASISTENCIAS</b></h4>
                    <h6 class="card-subtitle">Registro de asistencia a los programas académicos</h6>
                    
                    @if ($message = Session::get('danger'))
                        <div class="alert alert-danger" id="danger-message">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <script>
                        setTimeout(function() {
                            document.querySelectorAll('.alert.alert-danger').forEach(function(element) {
                                element.style.display = 'none';
                            });
                        }, 5000);
                    </script>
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
                                    <th><b>Id Asistencia</b></th>
                                    <th><b>Ficha Académica</b></th>
                                    <th><b>Fecha</b></th>
                                    <th><b>Hora Inicio</b></th>
                                    <th><b>Hora Fin</b></th>
                                    <th><b>Instructor</b></th>
                                    <th><b>Ambiente</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($asistencias as $asistencia)
                                    <tr>
                                        <td>{{ $asistencia->id_asistencia }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asistencia->id_ficha_academica }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asistencia->fecha }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asistencia->hinicio }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asistencia->hfin }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asistencia->instructor }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asistencia->nombre_ambiente}}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asistencia->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asistencia->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                             <div style="text-align:center">
                                                <a href="{{ route('asistencias.show', $asistencia->id_asistencia) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('asistencias.edit', $asistencia->id_asistencia) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusAsis', {{ $asistencia->id_asistencia }})"><i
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
