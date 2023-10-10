@extends('layouts.app')

@php
    $filtro = 'Detalle-practicas';
@endphp

@php
    $status_at = 'DetallePracticas';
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
                        <a href="{{ route('practicas.index') }}" class="btn btn-circle btn-success   mr-2"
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
                            <thead class="thead">
                                <tr>
                                    <th style="text-align:center;"><b>Ficha academica</b></th>
                                    <th><b>Usuario</b></th>
                                    <th><b>Nit Empresa</b></th>
                                    <th><b>Empresa</b></th>
                                    <th><b>Especialidad</b></th>
                                    <th><b>Tipo de Practica</b></th>
                                    <th><b>Fecha inicial</b></th>
                                    <th><b>Fecha final</b></th>
                                    <th><b>Jornada</b></th>
                                    <th><b>Etapa</b></th>
                                    <th><b>Municipio</b></th>
                                    <th><b>Ultima bitacora</b></th>
                                    <th><b>Observaciones</b></th>
                                    <th><b>Usuario que modifica</b></th>
                                    <th><b>Estado</b></th>

                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detallePracticas as $detallePractica)
                                    <tr>
                                        <td style="text-align:center;">{{ $detallePractica->practica->id_ficha_academica }}</td>
                                        <td>{{ $detallePractica->usuario->nombre }}
                                            {{ $detallePractica->usuario->apellido }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->nit_empresa }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->nom_empresa }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->especialidad }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->id_tipo_practica === 1 ? 'Pasantia' : ($detallePractica->id_tipo_practica === 2 ? 'Contrato de aprendizaje' : ($detallePractica->id_tipo_practica === 3 ? 'Vinculación laboral' : ($detallePractica->id_tipo_practica === 4 ? 'Proyecto productivo' : ''))) }}
                                        &nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->finicio }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->ffin }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->jornada === 'm' ? 'Mixta' : ($detallePractica->jornada === 'd' ? 'Diurna' : ($detallePractica->jornada === 'n' ? 'Nocturna' : '')) }}
                                        </td>
                                        <td>{{ $detallePractica->id_etapa === 1 ? 'Practica' : ($detallePractica->id_etapa === 2 ? 'Lectiva - Practica' : '') }}
                                        </td>
                                        <td>{{ $detallePractica->cod_municipio == 1 ? 'Manizales': ($detallePractica->cod_municipio == 2 ? 'La Dorada' : ($detallePractica->cod_municipio == 3 ? 'Villa Maria' : '' ) ) }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->bitacora }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->observacion }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->usermod_at }}&nbsp;&nbsp;</td>
                                        <td>{{ $detallePractica->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;</td>
                                        <td>
                                            <div style="text-align:right">
                                                <a
                                                    href="{{ route('visitas.index') }}"><i
                                                        class="fa fa-fw fa-eye" style="font-size:20px;color:#145da7;"></i>
                                                </a>
                                                <a
                                                    href="{{ route('detalle-practica.edit', $detallePractica->id_detalle_practica) }}"><i
                                                        class="fa fa-fw fa-edit" style="font-size:20px;color:#df8b08;"></i>
                                                </a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusDetePrac', {{ $detallePractica->id_detalle_practica }})"><i
                                                        class="fa fa-fw fa-trash" style="font-size:20px;color:#C14061;"></i>
                                                </a>
                                            </div>
                                        </td>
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
