@extends('layouts.app')

@section('template_title')
    {{ $agenda->name ?? "{{ __('Show') Agenda" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Agenda</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('agendas.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Agenda:</strong>
                            {{ $agenda->id_agenda }}
                        </div>
                        <div class="form-group">
                            <strong>Id Comite:</strong>
                            {{ $agenda->id_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Fecha:</strong>
                            {{ $agenda->fecha }}
                        </div>
                        <div class="form-group">
                            <strong>Hora:</strong>
                            {{ $agenda->hora }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $agenda->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $agenda->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
