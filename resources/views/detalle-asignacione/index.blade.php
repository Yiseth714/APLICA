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
                                        <th>No</th>
                                        
										<th>Id Detalle Asignacion</th>
										<th>Id Asignacion Ambiente</th>
										<th>Id Numero Placa</th>
										<th>Verificacion</th>
										<th>Id Tipo Novedad</th>
										<th>Novedad</th>
										<th>Solucionado</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detalleAsignaciones as $detalleAsignacione)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $detalleAsignacione->id_detalle_asignacion }}</td>
											<td>{{ $detalleAsignacione->id_asignacion_ambiente }}</td>
											<td>{{ $detalleAsignacione->id_numero_placa }}</td>
											<td>{{ $detalleAsignacione->verificacion }}</td>
											<td>{{ $detalleAsignacione->id_tipo_novedad }}</td>
											<td>{{ $detalleAsignacione->novedad }}</td>
											<td>{{ $detalleAsignacione->solucionado }}</td>
											<td>{{ $detalleAsignacione->usermod_at }}</td>
											<td>{{ $detalleAsignacione->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>

                                            <td>
                                                <form action="{{ route('detalle-asignaciones.destroy',$detalleAsignacione->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('detalle-asignaciones.show',$detalleAsignacione->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('detalle-asignaciones.edit',$detalleAsignacione->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}</button>
                                                </form>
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
