 
 @extends('layouts.app')

@php
    $filtro = 'Novedades';
@endphp

@php
    $status_at = 'Novedades';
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
            <li class="breadcrumb-item active"><strong>Ausentismo</strong></li>
            <li class="breadcrumb-item active"><strong>Novedades</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('novedades.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva novedad"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE NOVEDADES</b></h4>
                    <h6 class="card-subtitle">Registro de novedades por ausentismo a un programa académico</h6>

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

                    @if ($message = Session::get('warning'))
                        <div class="alert alert-warning" id="warning-message">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <script>
                        setTimeout(function() {
                            document.querySelectorAll('.alert.alert-warning').forEach(function(element) {
                                element.style.display = 'none';
                            });
                        }, 10000);
                    </script>

                    <div class="table-responsive m-t-40 pb-2">
                        <table id="example23" class="display nowrap table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th style="text-align:center;"><b>Id</b></th>
                                    <th><b>Tipo Novedad</b></th>
                                    <th><b>Categoría</b></th>
                                    <th><b>Ficha Académica</b></th>
                                    <th><b>Asistencia para el día</b></th>
                                    <th><b>Usuario con la novedad</b></th>
                                    <th style="text-align:center;"><b>Documento</b></th>
                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($novedades as $novedade)
                                    @php
                                        $docNovedad = $novedade->documento ?: ($novedade->id_documento ? \App\Models\Documento::find($novedade->id_documento) : null);
                                    @endphp
                                    <tr>
                                        <td style="text-align:center;">{{ $novedade->id_novedad }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $novedade->tiponovedade->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                            @switch($novedade->categoria)
                                                @case('E')
                                                    <span>Excusa</span>
                                                @break

                                                @case('F')
                                                    <span>Falta</span>
                                                @break

                                                @case('R')
                                                    <span>Retraso</span>
                                                @break

                                                @case('O')
                                                    <span>Observacion</span>
                                                @break

                                                @default
                                                    <span></span>
                                            @endswitch
                                        </td>
                                        <td>{{ $novedade->asistencia->id_ficha_academica }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $novedade->asistencia->fecha }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $novedade->id_usuario }} - {{ $novedade->usuarios->nombre }} {{ $novedade->usuarios->apellido }}&nbsp;&nbsp;&nbsp;</td>
                                        <td style="text-align:center;">
                                            @if ($docNovedad)
                                                <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $docNovedad->id_documento) }}', '{{ $docNovedad->nombre }}', '{{ pathinfo($docNovedad->url ?: $docNovedad->nombre, PATHINFO_EXTENSION) }}')" class="btn btn-xs btn-outline-danger" title="Previsualizar o descargar PDF">
                                                    <i class="fa fa-file-pdf-o text-danger mr-1"></i> Ver PDF
                                                </a>
                                            @else
                                                <span class="text-muted" style="font-size: 0.85em;">Sin documento</span>
                                            @endif
                                        </td>
                                        <td>
                                             <div style="text-align:right;">
                                                @if ($docNovedad)
                                                    <a href="javascript:void(0)" onclick="verDocumentoModal('{{ route('documentos.descargar', $docNovedad->id_documento) }}', '{{ $docNovedad->nombre }}', '{{ pathinfo($docNovedad->url ?: $docNovedad->nombre, PATHINFO_EXTENSION) }}')" title="Previsualizar Documento">
                                                        <i class="fa fa-fw fa-search-plus" style="font-size:20px;color:#00897b;margin-right:4px;"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('novedades.show', $novedade->id_novedad) }}" title="Detalles"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('novedades.edit', $novedade->id_novedad) }}" title="Editar"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusNove', {{ $novedade->id_novedad }})" title="Inactivar"><i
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
