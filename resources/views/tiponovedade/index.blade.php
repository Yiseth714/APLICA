@extends('layouts.app')

@php
    $filtro = 'Tipo-Novedad';
@endphp

@php
    $status_at = 'Tipo-Novedad';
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
                <li class="breadcrumb-item active"><strong>Tipo de Novedad</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('tiponovedades.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear tipo de novedad"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO PARA TIPOS DE NOVEDADES</b></h4>
                    <h6 class="card-subtitle">Tipificación de los diferentes conceptos de novedad</h6>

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
                                    <th><b>Id</b></th>
                                    <th><b>Tipo de Novedad</b></th>
                                    <th><b>Descripción</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tiponovedades as $tiponovedade)
                                    <tr>
                                        <td>{{ $tiponovedade->id_tipo_novedad }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $tiponovedade->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $tiponovedade->descripcion }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $tiponovedade->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $tiponovedade->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                            <div style="text-align:center">
                                                <a href="{{ route('tiponovedades.show', $tiponovedade->id_tipo_novedad) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('tiponovedades.edit', $tiponovedade->id_tipo_novedad) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusTino', {{ $tiponovedade->id_tipo_novedad }})"><i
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
