@extends('layouts.app')

@php
    $filtro = 'Grupos';
@endphp

@php
    $status_at = 'Grupos';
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
            <li class="breadcrumb-item active"><strong>Grupos</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('grupos.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nuevo grupo"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                        {{--  @include(view('filtrosview')) --}}
                    </div>

                    <h4 class="card-title"><b>FORMULARIO GRUPOS DE USUARIOS</b></h4>
                    <h6 class="card-subtitle">Agrupación de usuarios vinculados a una ficha académica</h6>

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
                                    <th><b>Ficha</b></th>
                                    <th><b>Usuario</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($grupos as $grupo)
                                    <tr>
                                        <td>{{ $grupo->id_grupo }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $grupo->id_ficha_academica }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $grupo->usuario->id_usuario }} - {{ $grupo->usuario->nombre }} {{ $grupo->usuario->apellido }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $grupo->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $grupo->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                             <div style="text-align:center">
                                                <a href="{{ route('grupos.show', $grupo->id_grupo) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('grupos.edit', $grupo->id_grupo) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusGrup', {{ $grupo->id_grupo }})"><i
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
