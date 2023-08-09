@extends('layouts.app')

@section('template_title')
    {{ $parte->name ?? "{{ __('Show') Parte" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Parte</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('partes.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Parte:</strong>
                            {{ $parte->id_parte }}
                        </div>
                        <div class="form-group">
                            <strong>Id Comite:</strong>
                            {{ $parte->id_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Id Usuario:</strong>
                            {{ $parte->id_usuario }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $parte->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $parte->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
