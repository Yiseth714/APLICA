@extends('layouts.app')

@section('template_title')
    Parte
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Parte') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('partes.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Parte</th>
										<th>Id Comite</th>
										<th>Id Usuario</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($partes as $parte)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $parte->id_parte }}</td>
											<td>{{ $parte->id_comite }}</td>
											<td>{{ $parte->id_usuario }}</td>
											<td>{{ $parte->usermod_at }}</td>
											<td>{{ $parte->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>

                                            <td>
                                                <form action="{{ route('partes.destroy',$parte->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('partes.show',$parte->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('partes.edit',$parte->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $partes->links() !!}
            </div>
        </div>
    </div>
@endsection
