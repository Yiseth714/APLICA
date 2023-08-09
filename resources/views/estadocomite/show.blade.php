@extends('layouts.app')

@section('template_title')
    {{ $estadocomite->name ?? "{{ __('Show') Estadocomite" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Estadocomite</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('estadocomites.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Estado Comite:</strong>
                            {{ $estadocomite->id_estado_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Nombre:</strong>
                            {{ $estadocomite->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $estadocomite->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $estadocomite->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
