@extends('layouts.app')

@section('template_title')
    {{ $comite->name ?? "{{ __('Show') Comite" }}
@endsection

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item">Comité Organizador</li>
            <li class="breadcrumb-item active">Comité</li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Comite</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('comites.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Comite:</strong>
                            {{ $comite->id_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Finicio:</strong>
                            {{ $comite->finicio }}
                        </div>
                        <div class="form-group">
                            <strong>Ffin:</strong>
                            {{ $comite->ffin }}
                        </div>
                        <div class="form-group">
                            <strong>Descargos:</strong>
                            {{ $comite->descargos }}
                        </div>
                        <div class="form-group">
                            <strong>Id Tipo Decision:</strong>
                            {{ $comite->id_tipo_decision }}
                        </div>
                        <div class="form-group">
                            <strong>Decision:</strong>
                            {{ $comite->decision }}
                        </div>
                        <div class="form-group">
                            <strong>Apelacion:</strong>
                            {{ $comite->apelacion }}
                        </div>
                        <div class="form-group">
                            <strong>Id Estado Comite:</strong>
                            {{ $comite->id_estado_comite }}
                        </div>
                        <div class="form-group">
                            <strong>Id Motivo Citacion:</strong>
                            {{ $comite->id_motivo_citacion }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $comite->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $comite->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
