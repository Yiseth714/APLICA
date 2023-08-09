@extends('layouts.app')

@section('template_title')
    Reglamento
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Reglamento') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('reglamentos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Reglamento</th>
										<th>Capitulo</th>
										<th>Articulo</th>
										<th>Descripcion</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reglamentos as $reglamento)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $reglamento->id_reglamento }}</td>
											<td>{{ $reglamento->capitulo }}</td>
											<td>{{ $reglamento->articulo }}</td>
											<td>{{ $reglamento->descripcion }}</td>
											<td>{{ $reglamento->usermod_at }}</td>
											<td>{{ $reglamento->status_at }}</td>

                                            <td>
                                                <form action="{{ route('reglamentos.destroy',$reglamento->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('reglamentos.show',$reglamento->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('reglamentos.edit',$reglamento->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $reglamentos->links() !!}
            </div>
        </div>
    </div>
@endsection
