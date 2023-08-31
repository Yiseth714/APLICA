@extends('layouts.app')

@php
    $titulo = 'FORMULARIO ESTADO DE CUENTA';
@endphp

@section('content')
<div class="col-md-6">
    <div class="form-group">
        <label class="control-label">Fecha</label>
        {{ Form::date('fecha', $date->start, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy']) }}
        {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
    </div>
</div>
<div class="col-md-6">
    <div class="form-group">
        <label class="control-label">Fecha</label>
        {{ Form::date('fecha',$date->end, ['class' => 'form-control' . ($errors->has('fecha') ? ' is-invalid' : ''), 'placeholder' => 'dd/mm/yyyy']) }}
        {!! $errors->first('fecha', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
    </div>
</div>

<div class="float-right">
   <a href="{{ route('users.status') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
     {{ __('Buscar') }}
   </a><div class="float-right">
                                <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Create New') }}
                                </a>
                              </div>
</div>

<div class="card-body">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="thead">
                <tr>
                    <th>No</th>
					<th>Id Usuario</th>
					<th>Nombres</th>
					<th>Apellidos</th>
					<th>Fecha</th>
                    <th>Ambiente</th>
                    <th>Observacion</th>
                </tr>
            </thead>
            <tbody>
                @php
                $i= 0;
                @endphp
                @foreach ($data_note as $data)
                    <tr>
                        <td>{{ ++$i }}</td>
						<td>{{ $data->id_usuario }}</td>
						<td>{{ $data->user_name }}</td>
						<td>{{ $data->user_apel }}</td>
						<td>{{ $data->fecha_hora }}</td>
						<td>{{ $data->id_ambiente }}</td>
						<td>{{ $data->nota }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
