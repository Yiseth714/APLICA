@extends('layouts.app')

@section('template_title')
    Motivocitacione
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Motivocitacione') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('motivocitaciones.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Motivo Citacion</th>
										<th>Id Reglamento</th>
										<th>Es Falta</th>
										<th>Solicitante</th>
										<th>Justificacion</th>
										<th>Prioridad</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($motivocitaciones as $motivocitacione)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $motivocitacione->id_motivo_citacion }}</td>
											<td>{{ $motivocitacione->id_reglamento }}</td>
											<td>{{ $motivocitacione->es_falta }}</td>
											<td>{{ $motivocitacione->solicitante }}</td>
											<td>{{ $motivocitacione->justificacion }}</td>
											<td>{{ $motivocitacione->prioridad }}</td>
											<td>{{ $motivocitacione->usermod_at }}</td>
											<td>{{ $motivocitacione->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>

                                            <td>
                                                <form action="{{ route('motivocitaciones.destroy',$motivocitacione->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('motivocitaciones.show',$motivocitacione->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('motivocitaciones.edit',$motivocitacione->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $motivocitaciones->links() !!}
            </div>
        </div>
    </div>
@endsection
