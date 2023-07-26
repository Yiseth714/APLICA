@extends('layouts.app')
@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')

        <form method="POST" action="{{ url('/user') }}" role="form" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">

                    <div class="float-right">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-circle btn-info float-right mr-2"
                            title="Regresar" data-placement="left"><i class="fa fa-undo"></i></a>
                    </div>

                    <div class="float-right">
                        <button type="submit" class="btn btn-circle btn-info float-right mr-2" value="Guardar" title="Guardar"
                            data-placement="left">
                            <i class="fa fa-save"></i>
                        </button>
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE CUENTAS DEL SISTEMA</b></h4>
                    <h6 class="card-subtitle">Gestión de registro de cuentas en el sistema</h6>

                    <div class="row">
                        <!-- Row -->
                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Id Cuenta</label>
                                    {{ Form::text('id', $user->id, ['class' => 'form-control' . ($errors->has('id') ? ' is-invalid' : ''), 'placeholder' => '', 'required' => 'required']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nombre usuario de la cuenta</label>
                                    {{ Form::text('name', $user->name, ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : ''), 'placeholder' => '', 'required' => 'required']) }}
                                </div>
                            </div>
                        </div>

                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Id Usuario de la cuenta</label>
                                    {{ Form::text('id_usuario', $user->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'required' => 'required']) }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fotografía usuario</label>
                                    <input type="file" name="foto" id="foto"
                                        class="@error('foto') is-invalid @enderror">
                                    @error('foto')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Correo Electrónico</label>
                                    {{ Form::text('email', $user->email, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''), 'placeholder' => '', 'required' => 'required']) }}
                                    {!! $errors->first('email', '<div class="invalid-feedback">Este campo es requerido</div>') !!}
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">{{ __('Contraseña') }}</label>
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        required autocomplete="new-password">

                                    @error('password')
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
@endsection
