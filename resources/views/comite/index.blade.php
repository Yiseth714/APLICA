@extends('layouts.app')

@section('template_title')
    Comite
@endsection

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item">Comité Organizador</li>
            <li class="breadcrumb-item active">Comité</li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Comite') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('comites.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Comite</th>
										<th>Finicio</th>
										<th>Ffin</th>
										<th>Descargos</th>
										<th>Id Tipo Decision</th>
										<th>Decision</th>
										<th>Apelacion</th>
										<th>Id Estado Comite</th>
										<th>Id Motivo Citacion</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($comites as $comite)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $comite->id_comite }}</td>
											<td>{{ $comite->finicio }}</td>
											<td>{{ $comite->ffin }}</td>
											<td>{{ $comite->descargos }}</td>
											<td>{{ $comite->id_tipo_decision }}</td>
											<td>{{ $comite->decision }}</td>
											<td>{{ $comite->apelacion }}</td>
											<td>{{ $comite->id_estado_comite }}</td>
											<td>{{ $comite->id_motivo_citacion }}</td>
											<td>{{ $comite->usermod_at }}</td>
											<td>{{ $comite->status_at }}</td>

                                            <td>
                                                <form action="{{ route('comites.destroy',$comite->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('comites.show',$comite->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('comites.edit',$comite->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $comites->links() !!}
            </div>
        </div>
    </div>
@endsection
