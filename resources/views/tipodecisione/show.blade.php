@extends('layouts.app')

@section('template_title')
    {{ $tipodecisione->name ?? "{{ __('Show') Tipodecisione" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Tipodecisione</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('tipodecisiones.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Tipo Decision:</strong>
                            {{ $tipodecisione->id_tipo_decision }}
                        </div>
                        <div class="form-group">
                            <strong>Nombre:</strong>
                            {{ $tipodecisione->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $tipodecisione->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $tipodecisione->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
