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
                <li class="breadcrumb-item active"><strong>Grupos</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('grupos.update', $grupo->id_grupo) }}" role="form" enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('grupos.index') }}" class="btn btn-circle btn-success float-right mr-2"
                                data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE GRUPOS</b></h4>
                        <h6 class="card-subtitle">Datos de grupo</h6>

                        <div class="row">

                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Id Grupo</label>
                                    {{ Form::text('id_grupo', $grupo->id_grupo, ['class' => 'form-control' . ($errors->has('id_grupo') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Id Ficha Académica</label>
                                    {{ Form::text('id_ficha_academica', $grupo->fichaAcademica->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            {{-- </div> --}}

                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Id de usuario y nombre completo</label>
                                    {{ Form::text('usuario', $grupo->usuario->id_usuario . '  ' . $grupo->usuario->nombre . ' ' . $grupo->usuario->apellido, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), $errors->has('usuario') ? ' is-invalid' : '', 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            {{-- </div> --}}

                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>
                            {{-- <div class="row"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Creado</label>
                                    {{ Form::text('created_at', $grupo->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Actualizado</label>
                                    {{ Form::text('updated_at', $grupo->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            {{-- </div> --}}
                            <!--/row-->
                            {{-- <div class="row"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Modificado</label>
                                    {{ Form::text('usermod_at', $grupo->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Estado</label>
                                    {{ Form::text('status_at', $grupo->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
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
