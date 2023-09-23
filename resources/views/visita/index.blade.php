@extends('layouts.app')

@php
    $filtro = 'Visitas';
@endphp

@php
    $status_at = 'Visitas';
@endphp

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Seguimiento Prácticas</strong></li>
                <li class="breadcrumb-item active"><strong>Visitas</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('visitas.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva visita"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE VISITAS SEGUIMIENTO A PRACTICAS </b></h4>
                    <h6 class="card-subtitle">Visitas de control y seguimiento</h6>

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
                                    <th><b>Id Visita</b></th>
                                    <th><b>Fecha Visita</b></th>
                                    <th><b>Atendido por</b></th>
                                    <th><b>Observaciones</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($visitas as $visita)
                                    <tr>
                                        <td>{{ $visita->id_visita }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->fecha }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->atendido }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->observaciones }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                            <div style="text-align:center">
                                                <a href="{{ route('visitas.show', $visita->id_visita) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('visitas.edit', $visita->id_visita) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusVisita', {{ $visita->id_visita }})"><i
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
