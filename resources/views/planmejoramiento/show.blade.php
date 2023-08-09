@extends('layouts.app')

@section('template_title')
    {{ $planmejoramiento->name ?? "{{ __('Show') Planmejoramiento" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Planmejoramiento</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('planmejoramientos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Plan Mejoramiento:</strong>
                            {{ $planmejoramiento->id_plan_mejoramiento }}
                        </div>
                        <div class="form-group">
                            <strong>Id Comite:</strong>
                            {{ $planmejoramiento->id_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Actividad:</strong>
                            {{ $planmejoramiento->actividad }}
                        </div>
                        <div class="form-group">
                            <strong>Fecha Entrega:</strong>
                            {{ $planmejoramiento->fecha_entrega }}
                        </div>
                        <div class="form-group">
                            <strong>Responsable:</strong>
                            {{ $planmejoramiento->responsable }}
                        </div>
                        <div class="form-group">
                            <strong>Evidencia:</strong>
                            {{ $planmejoramiento->evidencia }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $planmejoramiento->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $planmejoramiento->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
