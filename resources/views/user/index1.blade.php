@extends('layouts.app')

@php
    $filtro = 'Cuentas';
@endphp

@php
    $status_at = 'Cuentas';
@endphp

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('user.create') }}" class="btn btn-circle btn-info float-right" data-placement="left"
                            title="Crear nueva área"><i class="fa fa-fw fa-file"></i></a>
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
                    
                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th><b>Id</b></th>
                                    <th><b>Cuenta</b></th>
                                    <th><b>Usuario</b></th>
                                    <th><b>Creado</b></th>
                                    <th><b>Modificado</b></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td><b>{{ $user->id }}</b></td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->created_at }}</td>
                                        <td>{{ $user->updated_at }}</td>
                                        <td>
                                            <div style="text-align:right">
                                                <a href=""><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#3374FF;"></i></a>
                                                <a href=""><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#4E9F1F;"></i></a>
                                                <a href=""
                                                    onClick=""><i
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
