@extends('layouts.app')

@section('template_title')
    {{ $asistencia->name ?? "{{ __('Show') Asistencia" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Asistencia</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('asistencias.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Asistencia:</strong>
                            {{ $asistencia->id_asistencia }}
                        </div>
                        <div class="form-group">
                            <strong>Id Ficha Academica:</strong>
                            {{ $asistencia->id_ficha_academica }}
                        </div>
                        <div class="form-group">
                            <strong>Fecha:</strong>
                            {{ $asistencia->fecha }}
                        </div>
                        <div class="form-group">
                            <strong>Hinicio:</strong>
                            {{ $asistencia->hinicio }}
                        </div>
                        <div class="form-group">
                            <strong>Hfin:</strong>
                            {{ $asistencia->hfin }}
                        </div>
                        <div class="form-group">
                            <strong>Instructor:</strong>
                            {{ $asistencia->instructor }}
                        </div>
                        <div class="form-group">
                            <strong>Ambiente:</strong>
                            {{ $asistencia->ambiente }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $asistencia->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $asistencia->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
