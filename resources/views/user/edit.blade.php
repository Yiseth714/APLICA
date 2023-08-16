{{-- @extends('layouts.app')

@section('template_title')
    {{ __('Update') }} User
@endsection

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Gestión de Usuarios</strong></li>
            <li class="breadcrumb-item active"><strong>Cuentas de acceso</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <section class="content container-fluid">
        <div class="">
            <div class="col-md-12">

                @includeif('partials.errors')

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Update') }} User</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('users.update', $user->id) }}"  role="form" enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
                            @csrf

                            @include('user.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection --}}

{{-- @extends('layouts.app')

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('usuarios.update', $user->id) }}" role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">

                    <div class="float-right">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-circle btn-success float-right mr-2"
                            title="Regresar" data-placement="left"><i class="fa fa-undo"></i></a>
                    </div>

                    <div class="float-right">
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-circle btn-success float-right mr-2"
                            title="Guardar" data-placement="left"><i class="fa fa-save"></i></a>
                    </div>

                    <h4 class="card-title"><b>EDITAR TÚ REGISTRO</b></h4>
                    <h6 class="card-subtitle">Acá puedes actualizar algunos datos de tu registro</h6>

                    <div class="row">
                        <!-- Row -->
                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Correo Electrónico</label>
                                    {{ Form::text('email', $user->email, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Número de Identificación</label>
                                    {{ Form::text('id_usuario', $user->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        </div>

                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nombre y Apellidos</label>
                                    {{ Form::text('name', $user->name, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Carga una fotografía (opcional)</label>
                                    <input type="file" name="foto" id="foto" class="@error('foto') is-invalid @enderror">
                                    @error('foto')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>        
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection --}}


@extends('layouts.app')

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')

        <form method="POST" action="{{ route('user.update', $user) }}" role="form" enctype="multipart/form-data">
            @csrf
            {{ method_field('PATCH') }}
            <div class="card">
                <div class="card-body">

                    <div class="float-right">
                        <a href="{{ route('user.show', $user) }}" class="btn btn-circle btn-success float-right mr-2"
                            title="Regresar" data-placement="left"><i class="fa fa-undo"></i></a>
                    </div>

                    <div class="float-right">
                        <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar" data-placement="left">
                            <i class="fa fa-save"></i>
                        </button>
                    </div>

                    <h4 class="card-title"><b>EDITAR TÚ REGISTRO</b></h4>
                    <h6 class="card-subtitle">Acá puedes actualizar algunos datos de tu registro</h6>


                    <div class="row">
                        <!-- Row -->
                        {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Correo Electrónico</label>
                                    {{ Form::text('email', $user->email, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Número de Identificación</label>
                                    {{ Form::text('id_usuario', $user->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>
                        {{-- </div> --}}

                        {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nombre y Apellidos</label>
                                    {{ Form::text('name', $user->name, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Carga una fotografía (opcional)</label>
                                    <input type="file" name="foto" id="foto" class="dropify">
                                    
                                    @error('foto')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        {{-- </div> --}}

                    </div>
                </div>
            </div>
        </form>

        <form method="POST" action="{{ route('user.updatePassword', $user) }}" role="form">
            <div class="card">
                    @csrf
                    {{ method_field('PATCH') }}
                    <div class="card-body">

                    <div class="float-right">
                        <button type="submit" class="btn btn-circle btn-success float-right mr-2" title="Guardar Contraseña" data-placement="left">
                            <i class="fa fa-save"></i>
                        </button>
                    </div>

                    <h4 class="card-title"><b>ACTUALIZAR CONTRASEÑA</b></h4>
                    <h6 class="card-subtitle">En este campo puedes actualizar la contraseña</h6>

                    <div class="row">
                        <!-- Row -->
                        {{-- <div class="row p-t-20"> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nueva Contraseña (opcional)</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Confirmar Contraseña</label>
                                    <input type="password" name="password_confirmation" class="form-control">
                                </div>
                            </div>
                        {{-- </div> --}}
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection

