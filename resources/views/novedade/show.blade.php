@extends('layouts.app')

@section('content')
    <style>
        .novedad-detalle label,
        .novedad-detalle .form-control,
        .novedad-detalle .card-title,
        .novedad-detalle .card-subtitle,
        .novedad-detalle h6 {
            color: #141414 !important;
        }

        .novedad-detalle .form-control[disabled] {
            color: #141414 !important;
            background-color: #f8f9fa;
            opacity: 1;
        }
    </style>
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
    @includeif('partials.errors')
    <form method="POST" action="{{ route('novedades.update', $novedade->id_novedad) }}" role="form"
        enctype="multipart/form-data" class="novedad-detalle">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="float-right">
                            <a href="{{ route('novedades.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE NOVEDADES</b></h4>
                        <h6 class="card-subtitle">Novedades de los usuarios registrados</h6>
                        <hr><br>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Id</label>
                                    {{ Form::text('id_novedad', $novedade->id_novedad, ['class' => 'form-control' . ($errors->has('id_novedad') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Tipo Novedad</label>
                                    {{-- <label style="font-weight: bold; color: #979b9b;">Tipo Novedad</label>  DE ESTA MANERA SE GENERA LA CONSULTA PARA QUE CARGUE EL NOMBRE QUE PROVIENE DE OTRA TABLA --}}
                                    <input type="text" class="form-control"
                                        value="{{ $tiponovedade[$novedade->id_tipo_novedad] }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Categoría</label>
                                    {{ Form::text(
                                        'categoria',
                                        $novedade->categoria === 'E'
                                            ? 'Excusa'
                                            : ($novedade->categoria === 'F'
                                                ? 'Falta'
                                                : ($novedade->categoria === 'R'
                                                    ? 'Retraso'
                                                    : 'Observación')),
                                        ['class' => 'form-control' . ($errors->has('categoria') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled'],
                                    ) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Ficha Académica</label>
                                    {{ Form::text('id_ficha_academica', $novedade->asistencia->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Asistenciapara el día</label>
                                    {{ Form::text('asistencia', '( ' . $novedade->asistencia->id_asistencia . ' ) ' . '  ' . $novedade->asistencia->fecha . '    ' . $novedade->asistencia->hinicio . ' / ' . $novedade->asistencia->hfin, ['class' => 'form-control' . ($errors->has('id_asistencia') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Usuario con la novedad</label>
                                    {{ Form::text('id_usuario', $novedade->id_usuario . ' - ' . $novedade->usuarios->nombre . ' ' . $novedade->usuarios->apellido, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Justificación</label>
                                    {{ Form::textarea('justificacion', $novedade->justificacion, ['class' => 'form-control' . ($errors->has('justificacion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Documento Adjunto (Soporte / Justificación)</label>
                                    @if ($documento && (!empty($documento->url) || !empty($documento->archivo)))
                                        @php
                                            $novedadDocUrl = route('documentos.descargar', $documento->id_documento);
                                            $novedadDescargarUrl = route('documentos.forzarDescargar', $documento->id_documento);
                                            $novedadExt = strtolower(pathinfo($documento->url ?: $documento->nombre, PATHINFO_EXTENSION));
                                        @endphp
                                        <div class="d-flex align-items-center mb-2">
                                            <a href="javascript:void(0)" onclick="verDocumentoModal('{{ $novedadDocUrl }}', '{{ $documento->nombre }}', '{{ $novedadExt }}')" class="btn btn-success btn-sm mr-2" title="Previsualizar">
                                                <i class="fa fa-search-plus"></i> Previsualizar ({{ $documento->nombre }})
                                            </a>
                                            <a href="{{ $novedadDocUrl }}" target="_blank" class="btn btn-outline-primary btn-sm mr-2">
                                                <i class="fa fa-external-link"></i> Abrir en pestaña
                                            </a>
                                            <a href="{{ $novedadDescargarUrl }}" class="btn btn-outline-secondary btn-sm">
                                                <i class="fa fa-download"></i> Descargar
                                            </a>
                                        </div>
                                    @else
                                        <h6 class="card-subtitle" style="color:#979b9b;">No se adjuntó soporte documental para esta novedad</h6>
                                    @endif
                                </div>
                            </div>

                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>

                            @php
                                $creadorNombre = $novedade->nombre_creador
                                    ?: trim(
                                        (optional($novedade->creador)->nombre ?? '') .
                                            ' ' .
                                            (optional($novedade->creador)->apellido ?? ''),
                                    );
                            @endphp
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Registrado por</label>
                                    {{ Form::text(
                                        'creador',
                                        $novedade->id_creador
                                            ? $novedade->id_creador . ($creadorNombre !== '' ? ' - ' . $creadorNombre : '')
                                            : 'No disponible (registro migrado)',
                                        ['class' => 'form-control', 'disabled'],
                                    ) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Creado</label>
                                    {{ Form::text('created_at', $novedade->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Actualizado</label>
                                    {{ Form::text('updated_at', $novedade->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Modificado</label>
                                    {{ Form::text('usermod_at', $novedade->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-weight: bold; color: #979b9b;">Estado</label>
                                    {{ Form::text('status_at', $novedade->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
