@extends('layouts.app')

@php
    $filtro = 'TipoNovAmbiente';
@endphp

@php
    $status_at = 'TipoNovAmbiente';
@endphp

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Ambientes</strong></li>
                <li class="breadcrumb-item active"><strong>Tipos de novedad ambiente</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('tipo_nov_ambientes.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva novedad de ambiente"><i
                                class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE TIPO DE NOVEDADES DE AMBIENTE</b></h4>
                    <h6 class="card-subtitle">Novedades de ambiente</h6>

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
                                    <th><b>Tipo de novedad</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tipo_nov_ambientes as $tipo_nov_ambiente)
                                    <tr>
                                        <td>{{ $tipo_nov_ambiente->id_tipo_novedad }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $tipo_nov_ambiente->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $tipo_nov_ambiente->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $tipo_nov_ambiente->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                            <div style="text-align:center">
                                                <a
                                                    href="{{ route('tipo_nov_ambientes.show', $tipo_nov_ambiente->id_tipo_novedad) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a
                                                    href="{{ route('tipo_nov_ambientes.edit', $tipo_nov_ambiente->id_tipo_novedad) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusTnovAmbi', {{ $tipo_nov_ambiente->id_tipo_novedad }})"><i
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
