@extends('layouts.app')

@php
    $filtro = 'Asignacion_ambientes';
@endphp

@php
    $status_at = 'Asignacion_ambientes';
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
                <li class="breadcrumb-item"><strong>Asignación de Ambientes</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('asignacion_ambientes.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva asignacion de ambiente"><i
                                class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE ASIGNACIÓN DE AMBIENTES</b></h4>
                    <h6 class="card-subtitle">Registro de asignación de ambientes</h6>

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
                                    <th><b>Código de asignación</b></th>
                                    <th><b>Fecha de ingreso</b></th>
                                    <th><b>Fecha de entrega</b></th>
                                    <th><b>Solicitante</b></th>
                                    <th><b>Ambiente</b></th>
                                    <th><b>Ficha Académica</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($asignacion_ambientes as $asignacion_ambiente)
                                    <tr>
                                        <td>{{ $asignacion_ambiente->id_asignacion_ambiente }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asignacion_ambiente->fingreso }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asignacion_ambiente->fentrega }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asignacion_ambiente->solicitante }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asignacion_ambiente->id_ambiente }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asignacion_ambiente->id_ficha_academica }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asignacion_ambiente->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $asignacion_ambiente->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>

                                            <div style="text-align:center">
                                                <a
                                                    href="{{ route('asignacion_ambientes.show', $asignacion_ambiente->id_asignacion_ambiente) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a
                                                    href="{{ route('asignacion_ambientes.edit', $asignacion_ambiente->id_asignacion_ambiente) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusAmbi', {{ $asignacion_ambiente->id_asignacion_ambiente }})"><i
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
