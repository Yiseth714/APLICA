@extends('layouts.app')

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('comites.update', $area->id_area) }}" role="form"
            enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">

                    <div class="float-right">
                        <a href="{{ route('areas.index') }}" class="btn btn-circle btn-success float-right mr-2"
                            data-placement="left"><i class="fa fa-undo"></i></a>

                    </div>
                    <h4 class="card-title"><b>FORMULARIO DE AREAS</b></h4>
                    <h6 class="card-subtitle">Areas formativas de la Institución</h6>

                    <div class="row">
                        <!-- Row -->
                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Id Comité</label>
                                    {{ Form::text('id_comite', $comite->id_comite, ['class' => 'form-control' . ($errors->has('id_comite') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fecha Inicio</label>
                                    {{ Form::date('finicio', $comite->finicio, ['class' => 'form-control' . ($errors->has('finicio') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        </div>

                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fecha Fin</label>
                                    {{ Form::date('ffin', $comite->ffin, ['class' => 'form-control' . ($errors->has('ffin') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Descargos</label>
                                    {{ Form::text('descargos', $comite->descargos, ['class' => 'form-control' . ($errors->has('descargos') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        </div>
                        <!--row-->
                        {{-- <div class="row">
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-left col-md-3">Descripción</label>
                                    <div class="col-md-12">
                                        {{ Form::textarea('descripcion', $area->descripcion, ['class' => 'form-control' . ($errors->has('descripcion') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly', 'style' => 'width:100%; height:100px;']) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--/title table-->
                        <div class="card-header bg-success">
                            <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Creado</label>
                                    {{ Form::text('created_at', $area->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Actualizado</label>
                                    {{ Form::text('updated_at', $area->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        </div>
                        <!--/row-->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Modificado</label>
                                    {{ Form::text('usermod_at', $area->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Estado</label>
                                    {{ Form::text('status_at', $area->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        </div> --}}

                    </div>
                </div>
            </div>
        </form>

    </section>
@endsection
