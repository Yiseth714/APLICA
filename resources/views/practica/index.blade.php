@extends('layouts.app')

@php
    $filtro = 'Practicas';
@endphp

@php
    $status_at = 'Practicas';
@endphp

@section('content')
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Seguimiento a practicas</strong></li>
                <li class="breadcrumb-item active"><strong>Practia</strong></li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('practica.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="right" title="Crear nueva practica"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                        <a href="{{ route('detalle-practica.index') }}" class="btn btn-circle btn-success float-left mr-2"
                            data-placement="left" title="ver practicas por aprendiz"><i class="fa fa-fw fa-users"></i></a>
                    </div>
                    <h4 class="card-title"><b>FORMULARIO ASIGNACIÓN DE GESTORES Y PRÁCTICAS</b></h4>
                    <h6 class="card-subtitle">Administración de etapa práctica y asignación de gestores</h6>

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
                    <div class="table-responsive  m-t-40 pb-3">
                        <table id="example23" class="display nowrap table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>

                                    <th style="text-align: center"><b>Ficha Académica</b></th>
                                    <th><b>Gestor de la Ficha</b></th>
                                    <th><b>Líder de Seguimiento</b></th>
                                    <th style="text-align: center"><b>Seguimiento a práctica</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($practicas as $practica)
                                    <tr>

                                        <td style="text-align: center">{{ $practica->id_ficha_academica }}&nbsp;&nbsp;</td>
                                        <td>{{ $practica->usuario->nombre }}
                                            {{ $practica->usuario->apellido }}&nbsp;&nbsp;</td>
                                        <td>@if ($practica->lideres->isNotEmpty())@foreach ($practica->lideres as $lider){{ $lider->nombre }} {{ $lider->apellido }}<br>@endforeach@else---@endif&nbsp;&nbsp;</td>
                                        <td style="text-align: center"><a title="Seguimiento por ficha académica"
                                                href="{{ route('detallePracticaPorFicha', $practica->id_practica) }}"><i
                                                    class="fa fa-building-o" style="font-size:12px;color:#106e56;"></i><i
                                                    class="fa fa-building-o" style="font-size:18px;color:#145da7;"></i><i
                                                    class="fa fa-building-o" style="font-size:12px;color:#106e56;"></i></a>
                                        </td>
                                        <td>
                                            <div style="text-align:center;">

                                                <a href="{{ route('practicas.edit', $practica->id_practica) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusPrac', {{ $practica->id_practica }})"><i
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
