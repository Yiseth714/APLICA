@extends('layouts.app')

@php
    $filtro = 'Agendas';
@endphp

@php
    $status_at = 'Agendas';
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
            <li class="breadcrumb-item active"><strong>Agenda</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('agendas.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva agenda"><i class="fa fa-fw fa-file"></i></a>
                        <a href="{{ route('calendar') }}" class="btn btn-circle btn-info float-right mr-2"
                            data-placement="left" title="Calendario"><i class="fa fa-fw fa-calendar"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE AGENDAS</b></h4>
                    <h6 class="card-subtitle">Agendas para los comités de evaluación y seguimiento</h6>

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
                                    <th><b>Registro Agenda</b></th>
                                    <th><b>Comité número</b></th>
                                    <th><b>Fecha</b></th>
                                    <th><b>Hora</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($agendas as $agenda)
                                    <tr>
                                        
                                        <td>{{ $agenda->id_agenda }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $agenda->id_comite }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $agenda->fecha }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $agenda->hora }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $agenda->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $agenda->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>

                                        <td>
                                             <div style="text-align:center">
                                                <a href="{{ route('agendas.show', $agenda->id_agenda) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('agendas.edit', $agenda->id_agenda) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusAgen', {{ $agenda->id_agenda }})"><i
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
