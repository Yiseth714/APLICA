@extends('layouts.app')

@section('template_title')
    {{ $desercione->name ?? "{{ __('Show') Desercione" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Desercione</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('deserciones.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Desercion:</strong>
                            {{ $desercione->id_desercion }}
                        </div>
                        <div class="form-group">
                            <strong>Deserto:</strong>
                            {{ $desercione->deserto }}
                        </div>
                        <div class="form-group">
                            <strong>Motivo Desercion:</strong>
                            {{ $desercione->motivo_desercion }}
                        </div>
                        <div class="form-group">
                            <strong>Fdesercion:</strong>
                            {{ $desercione->fdesercion }}
                        </div>
                        <div class="form-group">
                            <strong>Posible Desercion:</strong>
                            {{ $desercione->posible_desercion }}
                        </div>
                        <div class="form-group">
                            <strong>Motivo Posible Desercion:</strong>
                            {{ $desercione->motivo_posible_desercion }}
                        </div>
                        <div class="form-group">
                            <strong>Id Usuario:</strong>
                            {{ $desercione->id_usuario }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $desercione->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $desercione->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
