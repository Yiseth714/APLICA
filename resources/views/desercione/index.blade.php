@extends('layouts.app')

@section('template_title')
    Desercione
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Desercione') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('deserciones.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Desercion</th>
										<th>Deserto</th>
										<th>Motivo Desercion</th>
										<th>Fdesercion</th>
										<th>Posible Desercion</th>
										<th>Motivo Posible Desercion</th>
										<th>Id Usuario</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($deserciones as $desercione)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $desercione->id_desercion }}</td>
											<td>{{ $desercione->deserto }}</td>
											<td>{{ $desercione->motivo_desercion }}</td>
											<td>{{ $desercione->fdesercion }}</td>
											<td>{{ $desercione->posible_desercion }}</td>
											<td>{{ $desercione->motivo_posible_desercion }}</td>
											<td>{{ $desercione->id_usuario }}</td>
											<td>{{ $desercione->usermod_at }}</td>
											<td>{{ $desercione->status_at }}</td>

                                            <td>
                                                <form action="{{ route('deserciones.destroy',$desercione->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('deserciones.show',$desercione->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('deserciones.edit',$desercione->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $deserciones->links() !!}
            </div>
        </div>
    </div>
@endsection
