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
                        @if (!request()->route()->hasParameter('id_usuario'))
                            <a href="{{ route('detalle-practica.index') }}" class="btn btn-circle btn-success mr-2"
                                data-placement="left" title="Detalle Practica"><i class="fa fa-fw fa-users"></i>
                            </a>
                        @endif

                        <a href="{{ route('visitas.create', request()->route('id_usuario') ? ['id_usuario' => request()->route('id_usuario')] : []) }}"
                            class="btn btn-circle btn-success float-right" data-placement="left"
                            title="Crear nueva visita"><i class="fa fa-fw fa-file"></i></a>
                        @if (!request()->route()->hasParameter('id_usuario'))
                            @include('general.filtros.index')
                        @endif

                        @if (request()->route()->hasParameter('id_usuario'))
                            <a href="javascript:window.history.back();" class="btn btn-circle btn-success mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-arrow-left"></i>
                            </a>
                        @endif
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
                                    <th style="text-align:center;"><b>Id</b></th>
                                    <th><b>Fecha Visita</b></th>
                                    <th><b>Practicante</b></th>
                                    <th><b>Atendido por</b></th>
                                    <th><b>Observaciones</b></th>
                                    <th style="text-align:center;"><b>Documento</b></th>
                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($visitas as $visita)
                                    @php
                                        $docVisita = $visita->documento ?: \App\Models\Documento::where('id_usuario', $visita->id_usuario)->where('origen', 'PRA')->where('status_at', 'A')->latest('id_documento')->first();
                                    @endphp
                                    <tr>
                                        <td style="text-align:center;">{{ $visita->id_visita }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->fecha }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->usuario->id_usuario }} - {{ $visita->usuario->nombre }}
                                            {{ $visita->usuario->apellido }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->atendido }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $visita->observaciones }}&nbsp;&nbsp;&nbsp;</td>
                                        <td style="text-align:center;">
                                            @if ($docVisita)
                                                <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $docVisita->id_documento) }}', '{{ $docVisita->nombre }}', '{{ pathinfo($docVisita->url ?: $docVisita->nombre, PATHINFO_EXTENSION) }}')" class="btn btn-xs btn-outline-danger" title="Previsualizar o descargar PDF">
                                                    <i class="fa fa-file-pdf-o text-danger mr-1"></i> Ver PDF
                                                </a>
                                            @else
                                                <span class="text-muted" style="font-size: 0.85em;">Sin documento</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="text-align:right;">
                                                @if ($docVisita)
                                                    <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $docVisita->id_documento) }}', '{{ $docVisita->nombre }}', '{{ pathinfo($docVisita->url ?: $docVisita->nombre, PATHINFO_EXTENSION) }}')" title="Previsualizar Documento">
                                                        <i class="fa fa-fw fa-search-plus" style="font-size:20px;color:#00897b;margin-right:4px;"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('visitas.show', $visita->id_visita) }}" title="Detalles"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('visitas.edit', $visita->id_visita) }}" title="Editar"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusVisita', {{ $visita->id_visita }})" title="Inactivar"><i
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
