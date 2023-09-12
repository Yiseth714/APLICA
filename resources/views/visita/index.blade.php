@extends('layouts.app')

@section('template_title')
    Visita
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Visita') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('visitas.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Visita</th>
										<th>Id Detalle Practica</th>
										<th>Fecha</th>
										<th>Atendido</th>
										<th>Observaciones</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($visitas as $visita)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $visita->id_visita }}</td>
											<td>{{ $visita->id_detalle_practica }}</td>
											<td>{{ $visita->fecha }}</td>
											<td>{{ $visita->atendido }}</td>
											<td>{{ $visita->observaciones }}</td>
											<td>{{ $visita->usermod_at }}</td>
											<td>{{ $visita->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>

                                            <td>
                                                <form action="{{ route('visitas.destroy',$visita->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('visitas.show',$visita->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('visitas.edit',$visita->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $visitas->links() !!}
            </div>
        </div>
    </div>
@endsection
