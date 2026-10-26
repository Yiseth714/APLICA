@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Asistencia</strong></li>
                <li class="breadcrumb-item"><a href="{{ route('fichaacademicas.index') }}"><strong>Fichas Académicas</strong></a></li>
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
                        <a href="{{ route('fichaacademicas.index') }}"
                            class="btn btn-circle btn-success float-right mr-2" data-placement="left"
                            title="Regresar"><i class="fa fa-undo"></i></a>
                    </div>

                    <h4 class="card-title"><b>NOVEDADES DE LA FICHA ACADÉMICA</b></h4>
                    <h6 class="card-subtitle">
                        Ficha <b>{{ $fichaacademica->id_ficha_academica }}</b> -
                        {{ $programas[$fichaacademica->id_programa] ?? '' }}
                    </h6>

                    <div class="table-responsive m-t-40 pb-2">
                        <table id="example23" class="display nowrap table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th><b>Aprendiz</b></th>
                                    <th><b>Documento</b></th>
                                    <th style="text-align:center;"><b>Novedades</b></th>
                                    <th style="text-align:center;"><b>Inasistencias</b></th>
                                    <th style="text-align:center;"><b>Retardos</b></th>
                                    <th style="text-align:center;"><b>Faltas sin justificar</b></th>
                                    <th style="text-align:center;"><b>Excusas</b></th>
                                    <th style="text-align:center;"><b>Fugas</b></th>
                                    <th style="text-align:center;"><b>Ruta de deserción</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($aprendices as $aprendiz)
                                    <tr>
                                        <td>{{ $aprendiz->nombre }} {{ $aprendiz->apellido }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $aprendiz->id_usuario }}&nbsp;&nbsp;&nbsp;</td>
                                        <td style="text-align:center;">
                                            <span class="badge badge-pill badge-info">{{ $aprendiz->novedades }}</span>
                                        </td>
                                        <td style="text-align:center;">
                                            <span class="badge badge-pill badge-dark">{{ $aprendiz->inasistencias }}</span>
                                        </td>
                                        <td style="text-align:center;">
                                            <span class="badge badge-pill badge-warning">{{ $aprendiz->retardos }}</span>
                                        </td>
                                        <td style="text-align:center;">
                                            <span class="badge badge-pill badge-danger">{{ $aprendiz->faltas }}</span>
                                        </td>
                                        <td style="text-align:center;">
                                            <span class="badge badge-pill badge-secondary">{{ $aprendiz->excusas }}</span>
                                        </td>
                                        <td style="text-align:center;">
                                            <span class="badge badge-pill badge-primary">{{ $aprendiz->fugas }}</span>
                                        </td>
                                        <td style="text-align:center;">
                                            @if ($aprendiz->desercion_activa)
                                                <span class="badge badge-danger">Activada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-3">
                            {!! $aprendices->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
