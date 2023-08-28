@extends('layouts.app')

@section('template_title')
    {{ $practica->name ?? "{{ __('Show') Practica" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Practica</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('practicas.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Practica:</strong>
                            {{ $practica->id_practica }}
                        </div>
                        <div class="form-group">
                            <strong>Id Ficha Academica:</strong>
                            {{ $practica->id_ficha_academica }}
                        </div>
                        <div class="form-group">
                            <strong>Responsable:</strong>
                            {{ $practica->responsable }}
                        </div>
                        <div class="form-group">
                            <strong>Observacion:</strong>
                            {{ $practica->observacion }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $practica->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $practica->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
