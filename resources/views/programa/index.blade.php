@extends('layouts.app')

@php
    $filtro = 'Programas';
@endphp

@php
    $status_at = 'Programas';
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
            <li class="breadcrumb-item active"><strong>Programas</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('programas.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nuevo programa"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE PROGRAMAS</b></h4>
                    <h6 class="card-subtitle">Programas formativos y de aprendizaje</h6>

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
                                    <th><b>Area</b></th>
                                    <th><b>Programa</b></th>
                                    <th><b>Coordinador</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($programas as $programa)
                                    <tr>
                                        <td>{{ $programa->id_programa }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $programa->area->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $programa->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $programa->coordinador }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $programa->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $programa->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                             <div style="text-align:center">
                                                <a href="{{ route('programas.show', $programa->id_programa) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('programas.edit', $programa->id_programa) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusProg', {{ $programa->id_programa }})"><i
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
