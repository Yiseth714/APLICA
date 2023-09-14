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
                    <h4 class="card-title"><b>FORMULARIO DE PRÁCTICAS</b></h4>
                    <h6 class="card-subtitle">Administración de etapa práctica</h6>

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
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th><b>Id Práctica</b></th>
                                    <th><b>Id Ficha Acad'emica</b></th>
                                    <th><b>Responsable</b></th>
                                    <th><b>Observación</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($practicas as $practica)
                                    <tr>
                                        <td><b>{{ $practica->id_practica }}</b></td>
                                        <td><b>{{ $practica->id_ficha_academica }}</b></td>
                                        <td><b>{{ $practica->responsable }}</b></td>
                                        <td><b>{{ $practica->observacion }}</b></td>
                                        <td><b>{{ $practica->usermod_at }}</b></td>
                                        <td><b>{{ $practica->status_at }}</b></td>
                                        <td>

                                            <div style="text-align:center">
                                                <a href="{{ route('detallePracticaPorFicha', $practica->id_practica) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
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
            {!! $practicas->links() !!}
        </div>
    </div>
@endsection
