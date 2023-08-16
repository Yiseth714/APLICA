@extends('layouts.app')

@php
    $filtro = 'Usuarios';
@endphp

@php
    $status_at = 'Usuarios';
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
            <li class="breadcrumb-item active"><strong>Usuarios</strong></li></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('usuarios.create') }}" class="btn btn-circle btn-success float-right" title="Crear nuevo usuario"
                            data-placement="left"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                        <!--este incluye el modal creado en la carpeta filtros-->

                    </div>


                    <h4 class="card-title"><b>FORMULARIO DE USUARIOS</b></h4>
                    <h6 class="card-subtitle">Gestión de usuarios registrados en el sistema</h6>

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

                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th><b>Id</b></th>
                                    <th><b>Rol</b></th>
                                    <th><b>Nombre</b></th>
                                    <th><b>Apellidos</b></th>
                                    <th><b>Correo</b></th>
                                    <th><b>Telefono</b></th>
                                    <th><b>Direccion</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($usuarios as $usuario)
                                    <tr>
                                        <td><b>{{ $usuario->id_usuario }}</b></td>
                                        <td>{{ $usuario->role->nombre }}</td>
                                        <td>{{ $usuario->nombre }}</td>
                                        <td>{{ $usuario->apellido }}</td>
                                        <td>{{ $usuario->correo }}</td>
                                        <td>{{ $usuario->telefono }}</td>
                                        <td>{{ $usuario->direccion }}</td>
                                        <td>{{ $usuario->usermod_at }}</td>
                                        <td>{{ $usuario->status_at }}</td>
                                        <td>
                                            <div style="text-align:right">
                                                <a href="{{ route('usuarios.show', $usuario->id_usuario) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('usuarios.edit', $usuario->id_usuario) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusUsua', {{ $usuario->id_usuario }})"><i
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
