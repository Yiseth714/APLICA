@extends('layouts.app')

@section('template_title')
    {{ $detalleAsignacione->name ?? "{{ __('Show') Detalle Asignacione" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Detalle Asignacione</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('detalle-asignaciones.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Id Detalle Asignacion:</strong>
                            {{ $detalleAsignacione->id_detalle_asignacion }}
                        </div>
                        <div class="form-group">
                            <strong>Id Asignacion Ambiente:</strong>
                            {{ $detalleAsignacione->id_asignacion_ambiente }}
                        </div>
                        <div class="form-group">
                            <strong>Id Numero Placa:</strong>
                            {{ $detalleAsignacione->id_numero_placa }}
                        </div>
                        <div class="form-group">
                            <strong>Verificacion:</strong>
                            {{ $detalleAsignacione->verificacion }}
                        </div>
                        <div class="form-group">
                            <strong>Id Tipo Novedad:</strong>
                            {{ $detalleAsignacione->id_tipo_novedad }}
                        </div>
                        <div class="form-group">
                            <strong>Novedad:</strong>
                            {{ $detalleAsignacione->novedad }}
                        </div>
                        <div class="form-group">
                            <strong>Solucionado:</strong>
                            {{ $detalleAsignacione->solucionado }}
                        </div>
                        <div class="form-group">
                            <strong>Usermod At:</strong>
                            {{ $detalleAsignacione->usermod_at }}
                        </div>
                        <div class="form-group">
                            <strong>Status At:</strong>
                            {{ $detalleAsignacione->status_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
