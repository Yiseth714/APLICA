@extends('layouts.app')

@section('template_title')
    {{ $ambiente->name ?? "{{ __('Show') Ambiente" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Ambiente</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('ambientes.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Ambiente:</strong>
                            {{ $ambiente->id_ambiente }}
                        </div>
                        <div class="form-group">
                            <strong>Nombre:</strong>
                            {{ $ambiente->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Descripcion:</strong>
                            {{ $ambiente->descripcion }}
                        </div>
                        <div class="form-group">
                            <strong>Localizacion:</strong>
                            {{ $ambiente->localizacion }}
                        </div>
                        <div class="form-group">
                            <strong>Id Tipo Ambiente:</strong>
                            {{ $ambiente->id_tipo_ambiente }}
                        </div>
                        <div class="form-group">
                            <strong>Id Estado Ambiente:</strong>
                            {{ $ambiente->id_estado_ambiente }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $ambiente->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $ambiente->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
