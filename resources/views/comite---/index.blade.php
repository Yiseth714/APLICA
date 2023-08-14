@extends('layouts.app')

@php
    $filtro = 'Comites';
@endphp

@php
    $status_at = 'Comites';
@endphp

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('comites.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear Comite"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE COMITES</b></h4>
                    <h6 class="card-subtitle">Registro de un nuevo comité vinculado a un usuario</h6>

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
                                    <th><b>Inicio</b></th>
                                    <th><b>Fin</b></th>
                                    {{-- <th><b>Url</b></th> --}}
                                    <th><b>Descargos</b></th>
                                    <th><b>Estado</b></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($comites as $comite)
                                    <tr>
                                        <td><b>{{ $comite->id_comite }}</b></td>
                                        <td>{{ $comite->finicio }}</td>
                                        <td>{{ $comite->ffin }}</td>
                                        <td>{{ $comite->descargos }}</td>
                                        {{-- <td>{{ $comite->url }}</td> --}}
                                        <td>{{ $comite->usermod_at }}</td>
                                        <td>{{ $comite->status_at }}</td>
                                        <td>
                                            <div style="text-align:right">
                                                <a href="{{ route('comites.show', $comite->id_comite) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('comites.edit', $comite->id_comite) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusComi', {{ $comite->id_comite }})"><i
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
