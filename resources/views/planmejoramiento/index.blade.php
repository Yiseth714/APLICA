@extends('layouts.app')

@php
    $filtro = 'Plan-mejoramientos';
@endphp

@php
    $status_at = 'Plan-mejoramientos';
@endphp

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Comité</strong></li>
                <li class="breadcrumb-item active"><strong>Plan de Mejoramiento</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('comites.index', 'id_comite') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nuevo plan de mejoramiento"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO PLAN DE MEJORAMIENTO</b></h4>
                    <h6 class="card-subtitle">Seguimiento al plan de actividades para el mejoramiento del aprendiz</h6>

                    @if ($message = Session::get('success'))
                        <div class="alert alert-success" id="success-message">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    @if ($message = Session::get('danger'))
                        <div class="alert alert-danger" id="danger-message">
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
                                    <th><b>Comité y Aprendiz vinculado</b></th>
                                    <th><b>Actividad</b></th>
                                    <th><b>Fecha Entrega</b></th>
                                    <th><b>Responsable</b></th>
                                    <th><b>Aprobado</b></th>
                                    <th style="text-align:center;"><b>Documento</b></th>
                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($planmejoramientos as $planmejoramiento)
                                    @php
                                        $docPlan = $planmejoramiento->documento ?: ($planmejoramiento->id_documento ? \App\Models\Documento::find($planmejoramiento->id_documento) : \App\Models\Documento::where('id_usuario', $planmejoramiento->responsable)->where('origen', 'PLM')->where('status_at', 'A')->latest('id_documento')->first());
                                    @endphp
                                    <tr>
                                        <td style="text-align:center;">{{ $planmejoramiento->id_plan_mejoramiento }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>( {{ $planmejoramiento->id_comite }} ) - {{ $planmejoramiento->comite->motivocitacione->usuarios->id_usuario }} - {{ $planmejoramiento->comite->motivocitacione->usuarios->nombre }} {{ $planmejoramiento->comite->motivocitacione->usuarios->apellido }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $planmejoramiento->actividad }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $planmejoramiento->fecha_entrega }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $planmejoramiento->responsable }} - {{ $planmejoramiento->responsablePlan->nombre }} {{ $planmejoramiento->responsablePlan->apellido }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $planmejoramiento->aprobado === 'S' ? 'Si finalizó (PM)' : 'No se ha entregado (PM)' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td style="text-align:center;">
                                            @if ($docPlan)
                                                <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $docPlan->id_documento) }}', '{{ $docPlan->nombre }}', '{{ pathinfo($docPlan->url ?: $docPlan->nombre, PATHINFO_EXTENSION) }}')" class="btn btn-xs btn-outline-danger" title="Previsualizar o descargar PDF">
                                                    <i class="fa fa-file-pdf-o text-danger mr-1"></i> Ver PDF
                                                </a>
                                            @else
                                                <span class="text-muted" style="font-size: 0.85em;">Sin documento</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="text-align:right">
                                                @if ($docPlan)
                                                    <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $docPlan->id_documento) }}', '{{ $docPlan->nombre }}', '{{ pathinfo($docPlan->url ?: $docPlan->nombre, PATHINFO_EXTENSION) }}')" title="Previsualizar Evidencia">
                                                        <i class="fa fa-fw fa-search-plus" style="font-size:20px;color:#00897b;margin-right:4px;"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('planmejoramientos.show', $planmejoramiento->id_plan_mejoramiento) }}" title="Detalles"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('planmejoramientos.edit', $planmejoramiento->id_plan_mejoramiento) }}" title="Editar"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusPlanMejo', {{ $planmejoramiento->id_plan_mejoramiento }})" title="Inactivar"><i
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
