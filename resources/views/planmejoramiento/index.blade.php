@extends('layouts.app')

@section('template_title')
    Planmejoramiento
@endsection

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Comité Organizador</strong></li>
            <li class="breadcrumb-item active">Plan de Mejoramiento</li>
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
                                {{ __('Planmejoramiento') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('planmejoramientos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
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
                                        
										<th>Id Plan Mejoramiento</th>
										<th>Id Comite</th>
										<th>Actividad</th>
										<th>Fecha Entrega</th>
										<th>Responsable</th>
										<th>Evidencia</th>
										<th>Usermod At</th>
										<th>Status At</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($planmejoramientos as $planmejoramiento)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
											<td>{{ $planmejoramiento->id_plan_mejoramiento }}</td>
											<td>{{ $planmejoramiento->id_comite }}</td>
											<td>{{ $planmejoramiento->actividad }}</td>
											<td>{{ $planmejoramiento->fecha_entrega }}</td>
											<td>{{ $planmejoramiento->responsable }}</td>
											<td>{{ $planmejoramiento->evidencia }}</td>
											<td>{{ $planmejoramiento->usermod_at }}</td>
											<td>{{ $planmejoramiento->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>

                                            <td>
                                                <form action="{{ route('planmejoramientos.destroy',$planmejoramiento->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('planmejoramientos.show',$planmejoramiento->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('planmejoramientos.edit',$planmejoramiento->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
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
                {!! $planmejoramientos->links() !!}
            </div>
        </div>
    </div>
@endsection
