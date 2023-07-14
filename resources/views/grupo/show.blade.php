@extends('layouts.app')

@section('template_title')
    {{ $grupo->name ?? "{{ __('Show') Grupo" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Grupo</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('grupos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Grupo:</strong>
                            {{ $grupo->id_grupo }}
                        </div>
                        <div class="form-group">
                            <strong>Id Ficha Academica:</strong>
                            {{ $grupo->id_ficha_academica }}
                        </div>
                        <div class="form-group">
                            <strong>Id Usuario:</strong>
                            {{ $grupo->id_usuario }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $grupo->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $grupo->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
