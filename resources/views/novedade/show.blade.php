@extends('layouts.app')

@section('template_title')
    {{ $novedade->name ?? "{{ __('Show') Novedade" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Novedade</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('novedades.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Novedad:</strong>
                            {{ $novedade->id_novedad }}
                        </div>
                        <div class="form-group">
                            <strong>Tipo Novedad:</strong>
                            {{ $novedade->tiponovedade->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Categoria:</strong>
                            {{ $novedade->categoria }}
                        </div>
                        <div class="form-group">
                            <strong>Ficha:</strong>
                            {{ $novedade->asistencia->id_ficha_academica }}
                        </div>
                        <div class="form-group">
                            <strong>Asistencia:</strong>
                            {{ $novedade->asistencia->fecha }}
                        </div>
                        <div class="form-group">
                            <strong>Id Usuario:</strong>
                            {{ $novedade->id_usuario }}
                        </div>
                        <div class="form-group">
                            <strong>Justificacion:</strong>
                            {{ $novedade->justificacion }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $novedade->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $novedade->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
