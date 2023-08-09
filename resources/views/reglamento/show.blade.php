@extends('layouts.app')

@section('template_title')
    {{ $reglamento->name ?? "{{ __('Show') Reglamento" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Reglamento</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('reglamentos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Reglamento:</strong>
                            {{ $reglamento->id_reglamento }}
                        </div>
                        <div class="form-group">
                            <strong>Capitulo:</strong>
                            {{ $reglamento->capitulo }}
                        </div>
                        <div class="form-group">
                            <strong>Articulo:</strong>
                            {{ $reglamento->articulo }}
                        </div>
                        <div class="form-group">
                            <strong>Descripcion:</strong>
                            {{ $reglamento->descripcion }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $reglamento->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $reglamento->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
