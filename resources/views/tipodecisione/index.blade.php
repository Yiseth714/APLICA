@extends('layouts.app')

@section('template_title')
    Tipodecisione
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Tipodecisione') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('tipodecisiones.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Tipo Decision</th>
										<th>Nombre</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tipodecisiones as $tipodecisione)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $tipodecisione->id_tipo_decision }}</td>
											<td>{{ $tipodecisione->nombre }}</td>
											<td>{{ $tipodecisione->usermod_at }}</td>
											<td>{{ $tipodecisione->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>

                                            <td>
                                                <form action="{{ route('tipodecisiones.destroy',$tipodecisione->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('tipodecisiones.show',$tipodecisione->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('tipodecisiones.edit',$tipodecisione->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $tipodecisiones->links() !!}
            </div>
        </div>
    </div>
@endsection
