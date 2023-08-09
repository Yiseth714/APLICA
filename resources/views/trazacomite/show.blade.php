@extends('layouts.app')

@section('template_title')
    {{ $trazacomite->name ?? "{{ __('Show') Trazacomite" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Trazacomite</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('trazacomites.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Traza Comite:</strong>
                            {{ $trazacomite->id_traza_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Id Comite:</strong>
                            {{ $trazacomite->id_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Fecha:</strong>
                            {{ $trazacomite->fecha }}
                        </div>
                        <div class="form-group">
                            <strong>Id Estado Comite:</strong>
                            {{ $trazacomite->id_estado_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Responsable:</strong>
                            {{ $trazacomite->responsable }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $trazacomite->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $trazacomite->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
