@extends('layouts.app')

@section('template_title')
    {{ $tiponovedade->name ?? "{{ __('Show') Tiponovedade" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Tiponovedade</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('tiponovedades.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Tipo Novedad:</strong>
                            {{ $tiponovedade->id_tipo_novedad }}
                        </div>
                        <div class="form-group">
                            <strong>Nombre:</strong>
                            {{ $tiponovedade->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Descripcion:</strong>
                            {{ $tiponovedade->descripcion }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $tiponovedade->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $tiponovedade->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
