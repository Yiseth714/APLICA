@extends('layouts.app')

@php
    $filtro = 'Detalle-practicas';
@endphp

@php
    $status_at = 'Detalle-practicas';
@endphp

@section('content')
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Seguimiento a practicas</strong></li>
                <li class="breadcrumb-item active"><strong>Practia</strong></li>
                <li class="breadcrumb-item active"><strong>Aprendices</strong></li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('practicas.index') }}" class="btn btn-circle btn-success mr-2"
                            data-placement="left" title="Regresar"><i class="fa fa-arrow-left"></i>
                        </a>
                        <a href="{{ route('detalle-practica.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="right" title="Asignar practica a un aprendiz "><i
                                class="fa fa-fw fa-file"></i></a>
                        @if (!request()->route()->hasParameter('id_practica'))
                            @include('general.filtros.index')
                        @endif

                    </div>
                    <h4 class="card-title"><b>FORMULARIO SEGUIMIENTO ETAPA PRACTICA</b></h4>
                    <h6 class="card-subtitle">Seguimiento etapa practica por Aprendiz</h6>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success" id="success-message">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    @if ($message = Session::get('error'))
                        <div class="alert alert-danger" id="error-message">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <script>
                        setTimeout(function() {
                            document.querySelectorAll('.alert.alert-success, .alert.alert-danger').forEach(function(element) {
                                element.style.display = 'none';
                            });
                        }, 5000);
                    </script>
                    <div class="table-responsive m-t-40 pb-2">
                        <table id="example23" class="display nowrap table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="thead">
                                <tr>
                                    <th style="text-align:center;"><b>Ficha academica</b></th>
                                    <th><b>Aprendiz y Documento</b></th>
                                    <th><b>Lider Seguimiento EP</b></th>
                                    <th><b>Concertación</b></th>
                                    <th><b>Primer visita</b></th>
                                    <th><b>Visita Final</b></th>
                                    <th><b>Nit Empresa</b></th>
                                    <th><b>Empresa</b></th>
                                    <th><b>Especialidad</b></th>
                                    <th><b>Alternativa De Etapa Productiva</b></th>
                                    <th><b>Fecha inicial</b></th>
                                    <th><b>Fecha final</b></th>
                                    <th><b>Ultima bitacora</b></th>
                                    <th><b> # Tel Aprendiz </b></th>
                                    <th><b>Correo del Aprendiz</b></th>
                                    <th><b>Observaciones</b></th>
                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detallePracticas as $detallePractica)
                                    <tr>
                                        <td style="text-align:center;">{{ $detallePractica->practica->id_ficha_academica }}
                                        </td>
                                        <td>{{ $detallePractica->id_usuario }} - {{ $detallePractica->usuario->nombre }}
                                            {{ $detallePractica->usuario->apellido }}&nbsp;&nbsp;</td>
                                        <td>@if ($detallePractica->lideres->isNotEmpty())@foreach ($detallePractica->lideres as $lider){{ $lider->nombre }} {{ $lider->apellido }}<br>@endforeach@else---@endif&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->fecha_concertacion }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->fecha_primer_visita }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->fecha_visita_final }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->nit_empresa }}&nbsp;&nbsp;</td>
                                        <td>@if (!empty($detallePractica->nit_empresa))<span class="badge badge-pill badge-success">Asignada</span>@else<span class="badge badge-pill badge-warning">Pendiente</span>@endif {{ $detallePractica->nom_empresa }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->especialidad }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->id_tipo_practica === 1 ? 'Pasantia' : ($detallePractica->id_tipo_practica === 2 ? 'Contrato de aprendizaje' : ($detallePractica->id_tipo_practica === 3 ? 'Vinculación laboral' : ($detallePractica->id_tipo_practica === 4 ? 'Proyecto productivo' : ''))) }}
                                            &nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->finicio }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->ffin }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->bitacora }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->telefono }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->correo_electronico }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->observacion }}&nbsp;&nbsp;</td>

                                        <td>
                                            <div style="text-align:right">
                                                <a title="Documentos del Aprendiz"
                                                    href="{{ route('detallePracticaDocumento', $detallePractica->id_usuario) }}"><i
                                                        class="fa fa-fw fa-file-archive-o"
                                                        style="font-size:20px;color:#C14061;"></i>
                                                </a>
                                                <a title="Visitas de seguimiento"
                                                href="{{ route('visitasPorAprendiz', $detallePractica->id_usuario) }}"><i class="fa fa-fw fa-calendar-o"
                                                        style="font-size:20px;color:#145da7;"></i>
                                                </a>
                                                <a title="Editar seguimiento"
                                                    href="{{ route('detalle-practica.edit', $detallePractica->id_detalle_practica) }}"><i
                                                        class="fa fa-fw fa-edit" style="font-size:20px;color:#df8b08;"
                                                        ></i>
                                                </a>
                                                <a title="Inactivar Aprendiz"
                                                href=""
                                                    onClick="updateStatus('updateStatusDetePrac', {{ $detallePractica->id_detalle_practica }})"><i
                                                        class="fa fa-fw fa-trash" style="font-size:20px;color:#C14061;"></i>
                                                </a>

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
