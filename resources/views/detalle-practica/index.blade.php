@extends('layouts.app')

@section('template_title')
    Detalle Practica
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Detalle Practica') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('detalle-practicas.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detallePracticas as $detallePractica)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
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
                                                <form action="{{ route('detalle-practicas.destroy',$detallePractica->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('detalle-practicas.show',$detallePractica->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('detalle-practicas.edit',$detallePractica->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $detallePracticas->links() !!}
            </div>
        </div>
    </div>
@endsection
