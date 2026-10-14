@extends('layouts.app')

@php
    $filtro = 'Fichas-Academicas';
@endphp

@php
    $status_at = 'Fichas-Academicas';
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
                <li class="breadcrumb-item active"><strong>Fichas Académicas</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('fichaacademicas.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva ficha"><i class="fa fa-fw fa-file"></i></a>
                        <a href="{{ route('importDf14') }}" class="btn btn-circle btn-success float-right mr-2"
                            data-placement="left" title="Cargar Df14"><i class="fa fa-upload"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE FICHAS ACADEMICAS</b></h4>
                    <h6 class="card-subtitle">Plan de estudio para un programa académico</h6>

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
                                    <th><b>Programa</b></th>
                                    <th><b>Inicio</b></th>
                                    <th><b>Fin</b></th>
                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fichaacademicas as $fichaacademica)
                                    <tr>
                                        <td style="text-align:center;">{{ $fichaacademica->id_ficha_academica }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $fichaacademica->programa->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $fichaacademica->finicio }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $fichaacademica->ffin }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                             <div style="text-align:right">
                                                <a
                                                    href="{{ route('fichaacademicas.novedades', $fichaacademica->id_ficha_academica) }}"
                                                    title="Ver novedades"><i class="fa fa-fw fa-bell"
                                                        style="font-size:20px;color:#00897b;"></i></a>
                                                <a
                                                    href="{{ route('fichaacademicas.show', $fichaacademica->id_ficha_academica) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>

                                                <a
                                                    href="{{ route('fichaacademicas.edit', $fichaacademica->id_ficha_academica) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusFiac', {{ $fichaacademica->id_ficha_academica }})"><i
                                                        class="fa fa-fw fa-trash"
                                                        style="font-size:20px;color:#C14061;"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-3">
                            {!! $fichaacademicas->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
