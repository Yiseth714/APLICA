@extends('layouts.app')

@section('template_title')
    {{ $tipoNovAmbiente->name ?? "{{ __('Show') Tipo Nov Ambiente" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Tipo Nov Ambiente</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('tipo-nov-ambientes.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Tipo Novedad:</strong>
                            {{ $tipoNovAmbiente->id_tipo_novedad }}
                        </div>
                        <div class="form-group">
                            <strong>Nombre:</strong>
                            {{ $tipoNovAmbiente->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $tipoNovAmbiente->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $tipoNovAmbiente->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
