@extends('layouts.app')

@php
    $filtro = 'Configurar-Permiso';
@endphp

@php
    $status_at = 'Configurar-Permiso';
@endphp

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Gestión de Usuarios</strong></li>
            <li class="breadcrumb-item active"><strong>Configuración Permiso</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('rolpermisos.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nuevo rol permiso"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE ROLES Y PERMISOS</b></h4>
                    <h6 class="card-subtitle">Configuración de accesos y permsios del sistema</h6>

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
                                    <th><b>Rol</b></th>
                                    <th><b>Permiso</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rolpermisos as $rolpermiso)
                                    <tr>
                                        <td>{{ $rolpermiso->id }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $rolpermiso->role->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $rolpermiso->permiso->nombre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $rolpermiso->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $rolpermiso->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                             <div style="text-align:center">
                                                <a href="{{ route('rolpermisos.show', $rolpermiso->id) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('rolpermisos.edit', $rolpermiso->id) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusRope', {{ $rolpermiso->id }})"><i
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
