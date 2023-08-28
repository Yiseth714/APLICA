@extends('layouts.app')

@section('template_title')
    {{ $detallePractica->name ?? "{{ __('Show') Detalle Practica" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Detalle Practica</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('detalle-practicas.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Detalle Practica:</strong>
                            {{ $detallePractica->id_detalle_practica }}
                        </div>
                        <div class="form-group">
                            <strong>Id Practica:</strong>
                            {{ $detallePractica->id_practica }}
                        </div>
                        <div class="form-group">
                            <strong>Id Usuario:</strong>
                            {{ $detallePractica->id_usuario }}
                        </div>
                        <div class="form-group">
                            <strong>Nit Empresa:</strong>
                            {{ $detallePractica->nit_empresa }}
                        </div>
                        <div class="form-group">
                            <strong>Nom Empresa:</strong>
                            {{ $detallePractica->nom_empresa }}
                        </div>
                        <div class="form-group">
                            <strong>Especialidad:</strong>
                            {{ $detallePractica->especialidad }}
                        </div>
                        <div class="form-group">
                            <strong>Id Tipo Practica:</strong>
                            {{ $detallePractica->id_tipo_practica }}
                        </div>
                        <div class="form-group">
                            <strong>Finicio:</strong>
                            {{ $detallePractica->finicio }}
                        </div>
                        <div class="form-group">
                            <strong>Ffin:</strong>
                            {{ $detallePractica->ffin }}
                        </div>
                        <div class="form-group">
                            <strong>Jornada:</strong>
                            {{ $detallePractica->jornada }}
                        </div>
                        <div class="form-group">
                            <strong>Id Etapa:</strong>
                            {{ $detallePractica->id_etapa }}
                        </div>
                        <div class="form-group">
                            <strong>Cod Municipio:</strong>
                            {{ $detallePractica->cod_municipio }}
                        </div>
                        <div class="form-group">
                            <strong>Id Estado Practicante:</strong>
                            {{ $detallePractica->id_estado_practicante }}
                        </div>
                        <div class="form-group">
                            <strong>Bitacora:</strong>
                            {{ $detallePractica->bitacora }}
                        </div>
                        <div class="form-group">
                            <strong>Observacion:</strong>
                            {{ $detallePractica->observacion }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $detallePractica->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $detallePractica->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
