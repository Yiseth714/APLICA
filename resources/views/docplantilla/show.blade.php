@extends('layouts.app')

@section('template_title')
    {{ $docplantilla->name ?? "{{ __('Show') Docplantilla" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Docplantilla</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('docplantillas.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Doc Plantilla:</strong>
                            {{ $docplantilla->id_doc_plantilla }}
                        </div>
                        <div class="form-group">
                            <strong>Nombre:</strong>
                            {{ $docplantilla->nombre }}
                        </div>
                        <div class="form-group">
                            <strong>Url:</strong>
                            {{ $docplantilla->url }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $docplantilla->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $docplantilla->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
