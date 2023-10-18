@extends('layouts.app')

@php
    $filtro = 'Permisos';
@endphp

@php
    $status_at = 'Permisos';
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
            <li class="breadcrumb-item active"><strong>Permisos</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('permisos.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nuevo permiso"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO PERMISOS DEL SISTEMA</b></h4>
                    <h6 class="card-subtitle">Permisos de acceso y gestión de datos</h6>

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
                                    <th><b>Perfil / Rol</b></th>
                                    <th><b>Módulo</b></th>
                                    <th><b>Formulario</b></th>
                                    <th><b>Solo Lectura</b></th>
                                    <th style="text-align:right;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($permisos as $permiso)
                                    <tr>
                                        <td style="text-align:center;">{{ $permiso->id_permiso }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $permiso->id_rol }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $permiso->id_modulo }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $permiso->id_formulario }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $permiso->lectura }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                             <div style="text-align:right;">
                                                <a href="{{ route('permisos.edit', $permiso->id_permiso) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusPerm', {{ $permiso->id_permiso }})"><i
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
