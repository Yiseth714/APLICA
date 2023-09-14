@extends('layouts.app')

@php
    $filtro = 'Inventarios';
@endphp

@php
    $status_at = 'Inventarios';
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
            <li class="breadcrumb-item"><strong>Inventario</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('inventarios.create') }}" class="btn btn-circle btn-success float-right" data-placement="left"
                            title="Crear nuevo inventario"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE INVENTARIOS</b></h4>
                    <h6 class="card-subtitle">Manejo de inventarios</h6>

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
                                    <th><b>Número de placa</b></th>
                                    <th><b>Nombre</b></th>
                                    <th><b>Descripción</b></th>
                                    <th><b>Categoria</b></th>
                                    <th><b>Ambiente</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inventarios as $inventario)
                                    <tr>
                                        <td>{{ $inventario->id_numero_placa }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $inventario->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $inventario->descripcion }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $inventario->id_categoria }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $inventario->id_ambiente }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $inventario->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $inventario->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>

                                             <div style="text-align:center">
                                                <a href="{{ route('inventarios.show', $inventario->id_numero_placa) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('inventarios.edit', $inventario->id_numero_placa) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusInventario', {{ $inventario->id_numero_placa }})"><i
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