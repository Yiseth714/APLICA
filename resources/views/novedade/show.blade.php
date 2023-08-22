@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Asistencia</strong></li>
                <li class="breadcrumb-item active"><strong>Ausentismo</strong></li>
                <li class="breadcrumb-item active"><strong>Novedades</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('novedades.update', $novedade->id_novedad) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="float-right">
                            <a href="{{ route('novedades.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE NOVEDADES</b></h4>
                        <h6 class="card-subtitle">Novedades de los usuarios registrados</h6>

                        <div class="row">
                            <!-- Row -->
                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Id Novedad</label>
                                    {{ Form::text('id_novedad', $novedade->id_novedad, ['class' => 'form-control' . ($errors->has('id_novedad') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tipo Novedad</label> Novedad</label>
                                    {{-- <label>Tipo Novedad</label>  DE ESTA MANERA SE GENERA LA CONULTA PARA QUE CARGUE EL NOMBRE QUE PROVIENE DE OTRA TABLA --}}
                                    {{ Form::select('id_novedad', [$novedade->tiponovedade->id => $novedade->tiponovedade->nombre], null, ['class' => 'form-control' . ($errors->has('id_novedad') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}

                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Categoria</label>
                                    {{ Form::text('categoria', $novedade->categoria, ['class' => 'form-control' . ($errors->has('categoria') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ficha</label>
                                    {{ Form::text('id_ficha_academica', $novedade->asistencia->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}

                            <!-- Row -->
                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Asistencia</label>
                                    {{ Form::text('asistencia', '( ' . $novedade->asistencia->id_asistencia . ' ) ' . $novedade->asistencia->fecha . ' - ' . $novedade->asistencia->hinicio . ' / ' . $novedade->asistencia->hfin, ['class' => 'form-control' . ($errors->has('id_asistencia') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Usuario</label>
                                    {{ Form::text('id_usuario', $novedade->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}

                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Justificación</label>
                                    {{ Form::textarea('justificacion', $novedade->justificacion, ['class' => 'form-control' . ($errors->has('justificacion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}

                            <!--/title table-->
                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>
                            {{-- <div class="row"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Creado</label>
                                    {{ Form::text('created_at', $novedade->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Actualizado</label>
                                    {{ Form::text('updated_at', $novedade->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}
                            <!--/row-->
                            {{-- <div class="row"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Modificado</label>
                                    {{ Form::text('usermod_at', $novedade->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Estado</label>
                                    {{ Form::text('status_at', $novedade->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    {{-- </section> --}}
@endsection
