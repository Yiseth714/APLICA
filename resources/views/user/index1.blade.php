@extends('layouts.app')

@php
    $filtro = 'Cuentas';
@endphp

@php
    $status_at = 'Cuentas';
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
                <li class="breadcrumb-item active"><strong>Cuentas de acceso</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('user.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nueva cuenta"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE CUENTAS DE ACCESO</b></h4>
                    <h6 class="card-subtitle">Credenciales de usuario para acceso al sistema</h6>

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
                                    <th><b>Cuenta</b></th>
                                    <th><b>Usuario</b></th>
                                    <th><b>Documento Identidad</b></th>
                                    <th><b>Creado</b></th>
                                    <th><b>Modificado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $user->email }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $user->name }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $user->id_usuario }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $user->created_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $user->updated_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                             <div style="text-align:center">
                                                <a href="{{ route('users.show1', $user->id) }}"><i class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('users.edit1', $user->id) }}"><i class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusUser', {{ $user->id }})"><i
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
