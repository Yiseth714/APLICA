@extends('layouts.app')

@section('template_title')
    Tipo Nov Ambiente
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Tipo Nov Ambiente') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('tipo-nov-ambientes.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Tipo Novedad</th>
										<th>Nombre</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($tipoNovAmbientes as $tipoNovAmbiente)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $tipoNovAmbiente->id_tipo_novedad }}</td>
											<td>{{ $tipoNovAmbiente->nombre }}</td>
											<td>{{ $tipoNovAmbiente->usermod_at }}</td>
											<td>{{ $tipoNovAmbiente->status_at }}</td>

                                            <td>
                                                <form action="{{ route('tipo-nov-ambientes.destroy',$tipoNovAmbiente->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('tipo-nov-ambientes.show',$tipoNovAmbiente->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('tipo-nov-ambientes.edit',$tipoNovAmbiente->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $tipoNovAmbientes->links() !!}
            </div>
        </div>
    </div>
@endsection
