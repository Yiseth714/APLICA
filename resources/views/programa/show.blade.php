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
                <li class="breadcrumb-item active"><strong>Programas</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('programas.update', $programa->id_programa) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="float-right">
                            <a href="{{ route('programas.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE PROGRAMAS</b></h4>
                        <h6 class="card-subtitle">Programas formativos y de aprendizaje</h6>

                        <div class="row">
                            <!-- Row -->
                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Registro</label>
                                    {{ Form::text('id_programa', $programa->id_programa, ['class' => 'form-control' . ($errors->has('id_programa') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Area</label>
                                    {{ Form::select('id_area', $areas, $programa->id_area, ['class' => 'form-control' . ($errors->has('id_area') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}
                            <!-- Row -->
                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nombre</label>
                                    {{ Form::text('nombre', $programa->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Coordinador</label>
                                    {{ Form::select('id_usuario', $usuarios, $programa->coordinador, ['class' => 'form-control' . ($errors->has('coordinador') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}
                            <!--row-->
                            {{-- <div class="row"> --}}
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3">Descripción</label>
                                    <div class="col-md-12">
                                        {{ Form::text('descripcion', $programa->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                    </div>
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
                                    {{ Form::text('created_at', $programa->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Actualizado</label>
                                    {{ Form::text('updated_at', $programa->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}
                            <!--/row-->
                            {{-- <div class="row"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Modificado</label>
                                    {{ Form::text('usermod_at', $programa->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Estado</label>
                                    {{ Form::text('status_at', $programa->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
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
