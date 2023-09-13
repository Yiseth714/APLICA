@extends('layouts.app')

{{-- @php
    $filtro = 'Practicas';
@endphp

@php
    $status_at = 'Practicas';
@endphp --}}

@section('content')
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Seguimiento a practicas</strong></li>
                <li class="breadcrumb-item active"><strong>Practia</strong></li>
                <li class="breadcrumb-item active"><strong>Aprendices</strong></li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('detalle-practica.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="right" title="Asignar practica a un aprendiz "><i
                                class="fa fa-fw fa-file"></i></a>
                        <a href="{{ route('practicas.index') }}" class="btn btn-circle btn-success float-right mr-2"
                            data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                    </div>
                    <h4 class="card-title"><b>FORMULARIO SEGUIMIENTO ETAPA PRACTICA</b></h4>
                    <h6 class="card-subtitle">Seguimiento etapa practica por Aprendiz</h6>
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
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead class="thead">
                                <tr>
                                    <th>Id Detalle Practica</th>
                                    <th>Id Practica</th>
                                    <th>Id Usuario</th>
                                    <th>Nit Empresa</th>
                                    <th>Nom Empresa</th>
                                    <th>Especialidad</th>
                                    <th>Id Tipo Practica</th>
                                    <th>Finicio</th>
                                    <th>Ffin</th>
                                    <th>Jornada</th>
                                    <th>Id Etapa</th>
                                    <th>Cod Municipio</th>
                                    <th>Id Estado Practicante</th>
                                    <th>Bitacora</th>
                                    <th>Observacion</th>
                                    <th>Usermod At</th>
                                    <th>Status At</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detallePracticas as $detallePractica)
                                    <tr>
                                        <td>{{ $detallePractica->id_detalle_practica }}</td>
                                        <td>{{ $detallePractica->id_practica }}</td>
                                        <td>{{ $detallePractica->id_usuario }}</td>
                                        <td>{{ $detallePractica->nit_empresa }}</td>
                                        <td>{{ $detallePractica->nom_empresa }}</td>
                                        <td>{{ $detallePractica->especialidad }}</td>
                                        <td>{{ $detallePractica->id_tipo_practica }}</td>
                                        <td>{{ $detallePractica->finicio }}</td>
                                        <td>{{ $detallePractica->ffin }}</td>
                                        <td>{{ $detallePractica->jornada }}</td>
                                        <td>{{ $detallePractica->id_etapa }}</td>
                                        <td>{{ $detallePractica->cod_municipio }}</td>
                                        <td>{{ $detallePractica->id_estado_practicante }}</td>
                                        <td>{{ $detallePractica->bitacora }}</td>
                                        <td>{{ $detallePractica->observacion }}</td>
                                        <td>{{ $detallePractica->usermod_at }}</td>
                                        <td>{{ $detallePractica->status_at }}</td>
                                        <td>
                                            <div style="text-align:right">
                                                <a
                                                    href="{{ route('detalle-practica.show', $detallePractica->id_detalle_practica) }}"><i
                                                        class="fa fa-fw fa-eye" style="font-size:20px;color:#145da7;"></i>
                                                </a>
                                                <a
                                                    href="{{ route('detalle-practica.edit', $detallePractica->id_detalle_practica) }}"><i
                                                        class="fa fa-fw fa-edit" style="font-size:20px;color:#df8b08;"></i>
                                                </a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusDetallePractica', {{ $detallePractica->id_detalle_practica }})"><i
                                                        class="fa fa-fw fa-trash" style="font-size:20px;color:#C14061;"></i>
                                                </a>
                                            </div>
                                        </td>
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detallePracticas as $detallePractica)
                                        <tr>
                                            <td>{{ $detallePractica->id_detalle_practica }}</td>
                                            <td>{{ $detallePractica->id_practica }}</td>
                                            <td>{{ $detallePractica->id_usuario }}</td>
                                            <td>{{ $detallePractica->nit_empresa }}</td>
                                            <td>{{ $detallePractica->nom_empresa }}</td>
                                            <td>{{ $detallePractica->especialidad }}</td>
                                            <td>{{ $detallePractica->id_tipo_practica }}</td>
                                            <td>{{ $detallePractica->finicio }}</td>
                                            <td>{{ $detallePractica->ffin }}</td>
                                            <td>{{ $detallePractica->jornada }}</td>
                                            <td>{{ $detallePractica->id_etapa }}</td>
                                            <td>{{ $detallePractica->cod_municipio }}</td>
                                            <td>{{ $detallePractica->id_estado_practicante }}</td>
                                            <td>{{ $detallePractica->bitacora }}</td>
                                            <td>{{ $detallePractica->observacion }}</td>
                                            <td>{{ $detallePractica->usermod_at }}</td>
                                            <td>{{ $detallePractica->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>
                                            <td>
                                                <form
                                                    action="{{ route('detalle-practica.destroy', $detallePractica->id) }}"
                                                    method="POST">
                                                    <a class="btn btn-sm btn-primary "
                                                        href="{{ route('detalle-practica.show', $detallePractica->id) }}"><i
                                                            class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success"
                                                        href="{{ route('detalle-practica.edit', $detallePractica->id) }}"><i
                                                            class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i
                                                            class="fa fa-fw fa-trash"></i> {{ __('Delete') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            {!! $detallePracticas->links() !!}
        </div>
    </div>
@endsection
