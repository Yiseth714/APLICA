@extends('layouts.app')

@section('template_title')
    Detalle Asignacione
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Detalle Asignacione') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('detalle-asignaciones.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Create New') }}
                                </a>
                              </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th style="text-align:center;"><b>Id</b></th>
										<th>Id Asignacion Ambiente</th>
										<th>Id Numero Placa</th>
										<th>Verificacion</th>
										<th>Id Tipo Novedad</th>
										<th>Novedad</th>
										<th>Solucionado</th>
                                        <th style="text-align:right;"><b>Acciones</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detalleAsignaciones as $detalleAsignacione)
                                        <tr>
											<td style="text-align:center;">{{ $detalleAsignacione->id_detalle_asignacion }}</td>
											<td>{{ $detalleAsignacione->id_asignacion_ambiente }}</td>
											<td>{{ $detalleAsignacione->id_numero_placa }}</td>
											<td>{{ $detalleAsignacione->verificacion }}</td>
											<td>{{ $detalleAsignacione->id_tipo_novedad }}</td>
											<td>{{ $detalleAsignacione->novedad }}</td>
											<td>{{ $detalleAsignacione->solucionado }}</td>
                                            <td>
                                                <div style="text-align:right">
                                                    <a href="{{ route('detalle-asignaciones.show', $detalleAsignacione->id_detalle_asignacion) }}"><i
                                                            class="fa fa-fw fa-eye"
                                                            style="font-size:20px;color:#145da7;"></i></a>
                                                    <a href="{{ route('detalle-asignaciones.edit', $detalleAsignacione->id_detalle_asignacion) }}"><i
                                                            class="fa fa-fw fa-edit"
                                                            style="font-size:20px;color:#df8b08;"></i></a>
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
                {!! $detalleAsignaciones->links() !!}
            </div>
        </div>
    </div>
@endsection
