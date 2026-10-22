@extends('layouts.app')

@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Gestión de Usuarios</strong></li>
                <li class="breadcrumb-item active"><strong>Mi Cuenta</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-message">
            <i class="fa fa-check-circle mr-1"></i> {{ $message }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($message = Session::get('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fa fa-info-circle mr-1"></i> {{ $message }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <p class="font-weight-bold mb-1"><i class="fa fa-exclamation-triangle mr-1"></i> Por favor verifique los siguientes errores:</p>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Tarjeta de Perfil Resumen -->
        <div class="col-lg-4 col-md-5">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <div class="m-t-20">
                        @if (!empty($user->foto))
                            <img src="{{ asset('storage/' . $user->foto) }}" class="img-circle shadow" width="130" height="130" style="object-fit: cover;" alt="{{ $user->name }}" />
                        @else
                            <img src="{{ asset('assets/images/users/download.png') }}" class="img-circle shadow" width="130" height="130" style="object-fit: cover;" alt="Avatar" />
                        @endif
                        <h4 class="card-title font-weight-bold m-t-15 m-b-0">{{ $user->name }}</h4>
                        <p class="badge badge-success px-3 py-1 font-12 m-t-5 font-weight-normal">
                            {{ $usuario->role->nombre ?? 'Usuario del Sistema' }}
                        </p>
                    </div>

                    <hr class="m-t-20 m-b-20">

                    <div class="text-left">
                        <small class="text-muted text-uppercase font-weight-bold">Correo Electrónico</small>
                        <p class="text-dark font-14 font-weight-normal mb-3"><i class="fa fa-envelope-o text-muted mr-1"></i> {{ $user->email }}</p>

                        <small class="text-muted text-uppercase font-weight-bold">Documento de Identidad</small>
                        <p class="text-dark font-14 font-weight-normal mb-3"><i class="fa fa-id-card-o text-muted mr-1"></i> {{ $user->id_usuario ?? 'No registrado' }}</p>

                        <small class="text-muted text-uppercase font-weight-bold">Teléfono de Contacto</small>
                        <p class="text-dark font-14 font-weight-normal mb-3"><i class="fa fa-phone text-muted mr-1"></i> {{ $usuario->telefono ?? 'Sin teléfono registrado' }}</p>

                        <small class="text-muted text-uppercase font-weight-bold">Dirección de Residencia</small>
                        <p class="text-dark font-14 font-weight-normal mb-0"><i class="fa fa-map-marker text-muted mr-1"></i> {{ $usuario->direccion ?? 'Sin dirección registrada' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta de Detalles y Accesos Rápidos -->
        <div class="col-lg-8 col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="card-title font-weight-bold mb-1"><b>MI CUENTA — DATOS PERSONALES</b></h4>
                            <h6 class="card-subtitle text-muted mb-0">Consulta y gestión de tu información personal y credenciales de acceso</h6>
                        </div>
                        <div>
                            <a href="{{ route('user.edit', $user->id) }}" class="btn btn-success waves-effect waves-light shadow-sm" title="Editar Mi Cuenta">
                                <i class="fa fa-edit mr-1"></i> Editar Mi Cuenta
                            </a>
                        </div>
                    </div>
                    <hr>

                    <h5 class="font-weight-bold text-success mb-3"><i class="fa fa-user-circle-o mr-1"></i> Información General</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted font-weight-bold font-12 text-uppercase mb-1">Nombre Completo</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->name }}" readonly disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted font-weight-bold font-12 text-uppercase mb-1">Documento de Identidad</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->id_usuario }}" readonly disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted font-weight-bold font-12 text-uppercase mb-1">Correo Electrónico (Acceso)</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->email }}" readonly disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted font-weight-bold font-12 text-uppercase mb-1">Número de Teléfono</label>
                            <input type="text" class="form-control bg-light" value="{{ $usuario->telefono ?? 'Sin teléfono registrado' }}" readonly disabled>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="text-muted font-weight-bold font-12 text-uppercase mb-1">Dirección de Residencia</label>
                            <input type="text" class="form-control bg-light" value="{{ $usuario->direccion ?? 'Sin dirección registrada' }}" readonly disabled>
                        </div>
                    </div>

                    <h5 class="font-weight-bold text-success mt-3 mb-3"><i class="fa fa-shield mr-1"></i> Seguridad y Acceso</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted font-weight-bold font-12 text-uppercase mb-1">Contraseña</label>
                            <div class="input-group">
                                <input type="password" class="form-control bg-light" value="********" readonly disabled>
                                <div class="input-group-append">
                                    <a href="{{ route('user.edit', $user->id) }}#cambiar-password" class="btn btn-outline-success font-12">
                                        <i class="fa fa-key mr-1"></i> Cambiar
                                    </a>
                                </div>
                            </div>
                            <small class="text-muted font-11">Tu contraseña está cifrada de forma segura (Hash Bcrypt).</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted font-weight-bold font-12 text-uppercase mb-1">Rol / Perfil Asignado</label>
                            <input type="text" class="form-control bg-light" value="{{ $usuario->role->nombre ?? 'Usuario' }}" readonly disabled>
                        </div>
                    </div>

                    <div class="card-header bg-light mt-3 p-3 rounded">
                        <h6 class="font-weight-bold mb-2 text-dark"><i class="fa fa-clock-o mr-1"></i> Información de Registro y Actividad</h6>
                        <div class="row font-12 text-muted">
                            <div class="col-sm-6">
                                <strong>Fecha de Creación:</strong> {{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : 'No disponible' }}
                            </div>
                            <div class="col-sm-6">
                                <strong>Última Actualización:</strong> {{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'No disponible' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        setTimeout(function() {
            var msg = document.getElementById('success-message');
            if (msg) {
                $(msg).fadeOut(500);
            }
        }, 5000);
    </script>
@endsection
