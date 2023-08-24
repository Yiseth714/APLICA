@extends('layouts.app')

@section('template_title')
    {{ $asignacionAmbiente->name ?? "{{ __('Show') Asignacion Ambiente" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Asignacion Ambiente</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('asignacion-ambientes.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Asignacion Ambiente:</strong>
                            {{ $asignacionAmbiente->id_asignacion_ambiente }}
                        </div>
                        <div class="form-group">
                            <strong>Fingreso:</strong>
                            {{ $asignacionAmbiente->fingreso }}
                        </div>
                        <div class="form-group">
                            <strong>Fentrega:</strong>
                            {{ $asignacionAmbiente->fentrega }}
                        </div>
                        <div class="form-group">
                            <strong>Solicitante:</strong>
                            {{ $asignacionAmbiente->solicitante }}
                        </div>
                        <div class="form-group">
                            <strong>Id Ambiente:</strong>
                            {{ $asignacionAmbiente->id_ambiente }}
                        </div>
                        <div class="form-group">
                            <strong>Id Ficha Academica:</strong>
                            {{ $asignacionAmbiente->id_ficha_academica }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $asignacionAmbiente->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $asignacionAmbiente->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
