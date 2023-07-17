{{-- @extends('layouts.app')

@section('template_title')
    {{ __('Create') }} User
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                @includeif('partials.errors')

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Create') }} User</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('users.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf

                            @include('user.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection --}}


<div class="float-right">
    <button type="submit" class="btn btn-circle btn-info float-right mr-2" title="Guardar"><i class="fa fa-save"></i></button>    
    <a href="{{ route('user.index') }}" class="btn btn-circle btn-info float-right mr-2" data-placement="left"><i class="fa fa-undo"></i></a>
    
</div>        
<h4 class="card-title"><b>FORMULARIO DE USUARIOS ADMINISTRADORES</b></h4>
<h6 class="card-subtitle">Gestión de usuarios registrados en el sistema</h6>

<div class="row">
    <!-- Row -->               
    <div class="row p-t-20">
                   
        <div class="col-md-6">
            <div class="form-group">
                <label>Nombre completo</label>
                {{ Form::text('nombre', $user->name, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('nombre', '<div class="invalid-feedback">:message</div>') !!}    
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Número de Identificación</label>
                {{ Form::text('id_usuario', $user->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '']) }}
            </div>
        </div>

        <div class="form-group">
            <label>Fotografía usuario</label>
            <input type="file" name="foto" id="foto" class="@error('foto') is-invalid @enderror">
            @error('foto')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div> 
        
        <div class="col-md-6">
            <div class="form-group">
                <label>Correo Electrónico</label>
                {{ Form::text('email', $user->email, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('email', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label>Verificar Correo Electrónico</label>
                {{ Form::text('email_verified_at', $user->email, ['class' => 'form-control' . ($errors->has('email') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('email_verified_at', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>

        {{-- <div class="row mb-3">
            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Correo Electrónico') }}</label>

            <div class="col-md-6">
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div> --}}

        <div class="row mb-3">
            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Contraseña') }}</label>

            <div class="col-md-6">
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>

        <div class="row mb-3">
            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirmar Contraseña') }}</label>

            <div class="col-md-6">
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
            </div>
        </div>
    </div>
    <!--row-->
   {{--  <div class="row p-t-20">
        <div class="col-md-6">
            <div class="form-group">
                <label>Nombre</label>
                {{ Form::text('nombre', $usuario->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('nombre', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
                    
        <div class="col-md-6">
            <div class="form-group">
                <label>Apellidos</label>
                {{ Form::text('apellido', $usuario->apellido, ['class' => 'form-control' . ($errors->has('apellido') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('apellido', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
    </div>
    <!--row-->
    <div class="row p-t-20">
        <div class="col-md-6">
            <div class="form-group">
                <label>Contacto</label>
                {{ Form::text('telefono', $usuario->telefono, ['class' => 'form-control' . ($errors->has('telefono') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('telefono', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
                    
        <div class="col-md-6">
            <div class="form-group">
                <label>Correo Electrónico</label>
                {{ Form::text('correo', $usuario->correo, ['class' => 'form-control' . ($errors->has('correo') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('correo', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
    </div>
    <!--row-->
    <div class="row p-t-20">
        <div class="col-md-12">
            <div class="form-group">
                <label>Dirección de Residencia</label>
                {{ Form::text('direccion', $usuario->direccion, ['class' => 'form-control' . ($errors->has('direccion') ? ' is-invalid' : ''), 'placeholder' => '']) }}
                {!! $errors->first('direccion', '<div class="invalid-feedback">:message</div>') !!}
            </div>
        </div>
    </div>
    
    <!--/title table-->
    <div class="card-header bg-info">
        <h4 class="m-b-0 text-white">Datos de control para el registro</h4>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Creado</label>
                {{ Form::text('created_at', $usuario->created_at, ['class' => 'form-control' . ($errors->has('created_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Actualizado</label>
                {{ Form::text('updated_at', $usuario->updated_at, ['class' => 'form-control' . ($errors->has('updated_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>
    <!--/row-->
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Modificado</label>
                {{ Form::text('usermod_at', $usuario->usermod_at, ['class' => 'form-control' . ($errors->has('usermod_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Estado</label>
                {{ Form::text('status_at', $usuario->status_at, ['class' => 'form-control' . ($errors->has('status_at') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
            </div>
        </div>
    </div>

</div>

 --}}