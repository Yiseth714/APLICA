@extends('layouts.app')

@section('template_title')
    {{ $inventario->name ?? "{{ __('Show') Inventario" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Inventario</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('inventarios.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Numero Placa:</strong>
                            {{ $inventario->id_numero_placa }}
                        </div>
                        <div class="form-group">
                            <strong>Nombre:</strong>
                            {{ $inventario->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Descripcion:</strong>
                            {{ $inventario->descripcion }}
                        </div>
                        <div class="form-group">
                            <strong>Id Categoria:</strong>
                            {{ $inventario->id_categoria }}
                        </div>
                        <div class="form-group">
                            <strong>Id Ambiente:</strong>
                            {{ $inventario->id_ambiente }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $inventario->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $inventario->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
