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
                <li class="breadcrumb-item active"><strong>Fichas Académicas</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('fichaacademicas.update', $fichaacademica->id_ficha_academica) }}" role="form"
        enctype="multipart/form-data">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="float-right">
                            <a href="{{ route('fichaacademicas.index') }}"
                                class="btn btn-circle btn-success float-right mr-2" data-placement="left"
                                title="Regresar"><i class="fa fa-undo"></i></a>
                        </div>

                        <h4 class="card-title"><b>FORMULARIO DE FICHAS ACADEMICAS</b></h4>
                        <h6 class="card-subtitle">Plan de estudio para un programa académico</h6>

                        <div class="row">
                            <!-- Row -->
                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Código Ficha</label>
                                    {{ Form::text('id_ficha_academica', $fichaacademica->id_ficha_academica, ['class' => 'form-control' . ($errors->has('id_ficha_academica') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Programa</label>
                                    {{ Form::select('id_programa', $programas, $fichaacademica->id_programa, ['class' => 'form-control' . ($errors->has('id_programa') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                    {{-- {!! $errors->first('id_programa', '<div class="invalid-feedback">Este campo es requerido</div>') !!} --}}
                                </div>
                            </div>
                            {{-- </div> --}}
                            <!-- Row -->
                            {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fecha Inicio</label>
                                    {{ Form::date('finicio', $fichaacademica->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fecha Fin</label>
                                    {{ Form::date('ffin', $fichaacademica->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}
                            <!--row-->
                            {{-- <div class="row"> --}}
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3">Descripción</label>
                                    <div class="col-md-12">
                                        {{ Form::text('descripcion', $fichaacademica->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                    </div>
                                </div>
                            </div>
                            <hr>

                            {{-- </div> --}}

                            <!--/title table-->
                            <h4 class="card-title"><b>LISTADO DE PERSONAL VINCULADO</b></h4>
                            <div class="table-responsive">
                                <div class="demo-checkbox">
                                    <table class="table color-table info-table">
                                        <thead>
                                            <tr>
                                                <th>Rol</th>
                                                <th>Número de Documento</th>
                                                <th>Participante</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data_group as $data)
                                                <tr>
                                                    <td>{{ $data->rol_name }}</td>
                                                    <td>{{ $data->id_usuario }}</td>
                                                    <td>{{ $data->user_name }} {{ $data->user_apel }} </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>



                            <!--/title table-->
                            <div class="card-header bg-success">
                                <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                            </div>
                            <hr>
                            {{-- <div class="row"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Creado</label>
                                    {{ Form::text('created_at', $fichaacademica->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Actualizado</label>
                                    {{ Form::text('updated_at', $fichaacademica->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            {{-- </div> --}}
                            <!--/row-->
                            {{-- <div class="row"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Modificado</label>
                                    {{ Form::text('usermod_at', $fichaacademica->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Estado</label>
                                    {{ Form::text('status_at', $fichaacademica->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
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
