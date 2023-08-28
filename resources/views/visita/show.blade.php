@extends('layouts.app')

@section('template_title')
    {{ $visita->name ?? "{{ __('Show') Visita" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Visita</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('visitas.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Visita:</strong>
                            {{ $visita->id_visita }}
                        </div>
                        <div class="form-group">
                            <strong>Id Detalle Practica:</strong>
                            {{ $visita->id_detalle_practica }}
                        </div>
                        <div class="form-group">
                            <strong>Fecha:</strong>
                            {{ $visita->fecha }}
                        </div>
                        <div class="form-group">
                            <strong>Atendido:</strong>
                            {{ $visita->atendido }}
                        </div>
                        <div class="form-group">
                            <strong>Observaciones:</strong>
                            {{ $visita->observaciones }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $visita->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $visita->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
