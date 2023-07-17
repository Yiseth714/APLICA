{{-- @extends('layouts.app')

@section('template_title')
    {{ $user->name ?? "{{ __('Show') User" }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} User</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary" href="{{ route('users.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Name:</strong>
                            {{ $user->name }}
                        </div>
                        <div class="form-group">
                            <strong>Email:</strong>
                            {{ $user->email }}
                        </div>
                        <div class="form-group">
                            <strong>Id Usuario:</strong>
                            {{ $user->id_usuario }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
 --}}

@extends('layouts.app')

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('usuarios.update', $user->id) }}" role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">

                    <div class="float-right">
                        <a href="{{ route('usuarios.index') }}" class="btn btn-circle btn-info float-right mr-2"
                            title="Regresar" data-placement="left"><i class="fa fa-undo"></i></a>
                    </div>

                    <div class="float-right">
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-circle btn-info float-right mr-2"
                            title="Editar" data-placement="left"><i class="fa fa-edit"></i></a>
                    </div>


                    <h4 class="card-title"><b>INFORMACIÓN DE TÚ REGISTRO</b></h4>
                    <h6 class="card-subtitle">Gestión de usuarios registrados en el sistema</h6>

                    <div class="row">
                        <!-- Row -->
                        <div class="row p-t-20">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nombre y Apellidos</label>
                                    {{ Form::text('id_usuario', $user->name, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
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
                                    <label>Correo Electrónico</label>
                                    {{ Form::text('id_usuario', $user->email, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Contraseña</label>
                                    <input type="password" class="form-control" name="password" value="" readonly>
                                    <small class="form-text text-muted">Recuerda cambiar tu contraseña por motivos de
                                        seguridad.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




                {{--  <div class="col-md-6">
                                 <div class="form-group">
                                     <label>Perfil / Rol</label>
                                     {{ Form::select('id_rol', $roles, $usuario->id_rol, ['class' => 'form-control' . ($errors->has('id_rol') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                     {!! $errors->first('id_rol', '<div class="invalid-feedback">:message</div>') !!}    
                                 </div>
                             </div>
                         </div>
                         <!--row-->
                         <div class="row p-t-20">
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label>Nombre</label>
                                     {{ Form::text('nombre', $usuario->nombre, ['class' => 'form-control' . ($errors->has('nombre') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                     {!! $errors->first('nombre', '<div class="invalid-feedback">:message</div>') !!}
                                 </div>
                             </div>
                                         
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label>Apellidos</label>
                                     {{ Form::text('apellido', $usuario->apellido, ['class' => 'form-control' . ($errors->has('apellido') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                     {!! $errors->first('apellido', '<div class="invalid-feedback">:message</div>') !!}
                                 </div>
                             </div>
                         </div>
                         <!--row-->
                         <div class="row p-t-20">
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label>Contacto</label>
                                     {{ Form::text('telefono', $usuario->telefono, ['class' => 'form-control' . ($errors->has('telefono') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                     {!! $errors->first('telefono', '<div class="invalid-feedback">:message</div>') !!}
                                 </div>
                             </div>
                                         
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label>Correo Electrónico</label>
                                     {{ Form::text('correo', $usuario->correo, ['class' => 'form-control' . ($errors->has('correo') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
                                     {!! $errors->first('correo', '<div class="invalid-feedback">:message</div>') !!}
                                 </div>
                             </div>
                         </div>
                         <!--row-->
                         <div class="row p-t-20">
                             <div class="col-md-12">
                                 <div class="form-group">
                                     <label>Dirección de Residencia</label>
                                     {{ Form::text('direccion', $usuario->direccion, ['class' => 'form-control' . ($errors->has('direccion') ? ' is-invalid' : ''), 'placeholder' => '', 'readOnly']) }}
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
                         </div> --}}

            </div>
        </form>

    </section>
@endsection
