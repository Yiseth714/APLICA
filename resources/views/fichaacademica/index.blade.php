@extends('layouts.app')

@php
    $filtro = 'Fichas-Academicas';
@endphp

@php
    $status_at = 'Fichas-Academicas';
@endphp

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('fichaacademicas.create') }}" class="btn btn-circle btn-info float-right"
                            data-placement="left" title="Crear nueva ficha"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                        {{-- <a href="{{ route('fichaacademicas.df14') }}" class="btn btn-circle btn-info float-right mr-2" data-placement="left" title="Cargar Df14"><i class="fa fa-book"></i></a> --}}
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE FICHAS ACADEMICAS</b></h4>
                    <h6 class="card-subtitle">Plan de estudio para un programa académico</h6>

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
                                    <th><b>Id ficha</b></th>
                                    <th><b>Programa</b></th>
                                    <th><b>Inicio</b></th>
                                    <th><b>Fin</b></th>
                                    <th><b>Descripción</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fichaacademicas as $fichaacademica)
                                    <tr>
                                        <td><b>{{ $fichaacademica->id_ficha_academica }}</b></td>
                                        <td>{{ $fichaacademica->programa->nombre }}</td>
                                        <td>{{ $fichaacademica->finicio }}</td>
                                        <td>{{ $fichaacademica->ffin }}</td>
                                        <td>{{ $fichaacademica->descripcion }}</td>
                                        <td>{{ $fichaacademica->usermod_at }}</td>
                                        <td>{{ $fichaacademica->status_at }}</td>
                                        <td>
                                            <div style="text-align:right">
                                                <a
                                                    href="{{ route('fichaacademicas.show', $fichaacademica->id_ficha_academica) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#3374FF;"></i></a>
                                                <a
                                                    href="{{ route('fichaacademicas.import', $fichaacademica->id_ficha_academica) }}"><i
                                                        class="fa fa-fw fa-table"
                                                        style="font-size:20px;color:#BA704F;"></i></a>
                                                <a
                                                    href="{{ route('fichaacademicas.edit', $fichaacademica->id_ficha_academica) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#4E9F1F;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusFiac', {{ $fichaacademica->id_ficha_academica }})"><i
                                                        class="fa fa-fw fa-trash"
                                                        style="font-size:20px;color:#C14061;"></i></a>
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
