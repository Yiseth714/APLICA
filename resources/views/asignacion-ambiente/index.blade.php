@extends('layouts.app')

@section('template_title')
    Asignacion Ambiente
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Asignacion Ambiente') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('asignacion-ambientes.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Asignacion Ambiente</th>
										<th>Fingreso</th>
										<th>Fentrega</th>
										<th>Solicitante</th>
										<th>Id Ambiente</th>
										<th>Id Ficha Academica</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($asignacionAmbientes as $asignacionAmbiente)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $asignacionAmbiente->id_asignacion_ambiente }}</td>
											<td>{{ $asignacionAmbiente->fingreso }}</td>
											<td>{{ $asignacionAmbiente->fentrega }}</td>
											<td>{{ $asignacionAmbiente->solicitante }}</td>
											<td>{{ $asignacionAmbiente->id_ambiente }}</td>
											<td>{{ $asignacionAmbiente->id_ficha_academica }}</td>
											<td>{{ $asignacionAmbiente->usermod_at }}</td>
											<td>{{ $asignacionAmbiente->status_at }}</td>

                                            <td>
                                                <form action="{{ route('asignacion-ambientes.destroy',$asignacionAmbiente->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('asignacion-ambientes.show',$asignacionAmbiente->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('asignacion-ambientes.edit',$asignacionAmbiente->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $asignacionAmbientes->links() !!}
            </div>
        </div>
    </div>
@endsection
