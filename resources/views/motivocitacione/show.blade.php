@extends('layouts.app')

@section('template_title')
    {{ $motivocitacione->name ?? "{{ __('Show') Motivocitacione" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Motivocitacione</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('motivocitaciones.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Motivo Citacion:</strong>
                            {{ $motivocitacione->id_motivo_citacion }}
                        </div>
                        <div class="form-group">
                            <strong>Id Reglamento:</strong>
                            {{ $motivocitacione->id_reglamento }}
                        </div>
                        <div class="form-group">
                            <strong>Es Falta:</strong>
                            {{ $motivocitacione->es_falta }}
                        </div>
                        <div class="form-group">
                            <strong>Solicitante:</strong>
                            {{ $motivocitacione->solicitante }}
                        </div>
                        <div class="form-group">
                            <strong>Justificacion:</strong>
                            {{ $motivocitacione->justificacion }}
                        </div>
                        <div class="form-group">
                            <strong>Prioridad:</strong>
                            {{ $motivocitacione->prioridad }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $motivocitacione->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $motivocitacione->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
