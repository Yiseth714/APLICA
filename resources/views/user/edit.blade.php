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
                <li class="breadcrumb-item"><a href="{{ route('user.show', $user->id) }}"><strong>Mi Cuenta</strong></a></li>
                <li class="breadcrumb-item active"><strong>Editar Perfil</strong></li>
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

    <!-- Formulario 1: Información Personal y de Perfil -->
    <form method="POST" action="{{ route('user.update', $user) }}" role="form" enctype="multipart/form-data" id="form-perfil-usuario">
        @csrf
        {{ method_field('PATCH') }}

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title font-weight-bold mb-1"><b><i class="fa fa-user mr-1 text-success"></i> EDITAR INFORMACIÓN PERSONAL</b></h4>
                        <h6 class="card-subtitle text-muted mb-0">Actualiza tus datos de contacto y de perfil en la aplicación</h6>
                    </div>
                    <div class="d-flex align-items-center">
                        <a href="{{ route('user.show', $user) }}" class="btn btn-secondary waves-effect mr-2" title="Cancelar cambios y regresar">
                            <i class="fa fa-undo mr-1"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-success waves-effect waves-light" id="btn-guardar-perfil" title="Guardar cambios">
                            <i class="fa fa-save mr-1"></i> Guardar Información
                        </button>
                    </div>
                </div>
                <hr><br>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted font-13">Nombre Completo <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                value="{{ old('name', $user->name) }}" required placeholder="Ingrese su nombre completo">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted font-13">Documento de Identidad</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->id_usuario }}" readonly disabled>
                            <small class="text-muted font-11">El documento de identidad es administrado por el centro educativo.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted font-13">Correo Electrónico (Acceso) <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                value="{{ old('email', $user->email) }}" required placeholder="ejemplo@correo.com">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="text-muted font-11">Este correo se utiliza para iniciar sesión en el sistema.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted font-13">Número de Teléfono / Contacto</label>
                            <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror" 
                                value="{{ old('telefono', $usuario->telefono ?? '') }}" placeholder="Ej: 3101234567">
                            @error('telefono')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted font-13">Dirección de Residencia</label>
                            <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror" 
                                value="{{ old('direccion', $usuario->direccion ?? '') }}" placeholder="Calle, Carrera, Barrio, Ciudad">
                            @error('direccion')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold text-muted font-13">Fotografía de Perfil (Opcional)</label>
                            @if (!empty($user->foto))
                                <div class="mb-2 d-flex align-items-center">
                                    <span class="mr-2 font-12 text-muted">Foto actual:</span>
                                    <img src="{{ asset('storage/' . $user->foto) }}" class="img-circle border" width="50" height="50" style="object-fit: cover;" alt="{{ $user->name }}">
                                </div>
                            @endif
                            <input type="file" name="foto" id="foto" class="dropify" data-max-file-size="2M" data-allowed-file-extensions="png jpg jpeg gif webp" />
                            @error('foto')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Formulario 2: Actualización Segura de Contraseña -->
    <div id="cambiar-password"></div>
    <form method="POST" action="{{ route('user.updatePassword', $user) }}" role="form" id="form-password-usuario">
        @csrf
        {{ method_field('PATCH') }}

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title font-weight-bold mb-1"><b><i class="fa fa-lock mr-1 text-warning"></i> GESTIÓN DE SEGURIDAD — CAMBIAR CONTRASEÑA</b></h4>
                        <h6 class="card-subtitle text-muted mb-0">Para mayor seguridad ingrese su contraseña actual antes de establecer la nueva</h6>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-warning text-white waves-effect waves-light shadow-sm" id="btn-guardar-password" title="Actualizar Contraseña">
                            <i class="fa fa-key mr-1"></i> Actualizar Contraseña
                        </button>
                    </div>
                </div>
                <hr><br>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted font-13">Contraseña Actual <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" 
                                required placeholder="Ingrese su contraseña actual">
                            @error('current_password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted font-13">Nueva Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="nueva_contrasena" class="form-control @error('password') is-invalid @enderror" 
                                required placeholder="Mínimo 8 caracteres">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="text-muted font-11">La contraseña debe tener mínimo 8 caracteres y ser diferente de la actual.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted font-13">Confirmar Nueva Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="confirmar_contrasena" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                required placeholder="Repita la nueva contraseña">
                            @error('password_confirmation')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inicializar Dropify si está disponible en la plantilla
            if (typeof $.fn.dropify === 'function') {
                $('.dropify').dropify({
                    messages: {
                        'default': 'Arrastre y suelte una imagen aquí o haga clic',
                        'replace': 'Arrastre y suelte o haga clic para reemplazar',
                        'remove':  'Quitar',
                        'error':   'Vaya, algo salió mal con el archivo.'
                    }
                });
            }

            // Indicador de carga en los botones al enviar formulario
            var formPerfil = document.getElementById('form-perfil-usuario');
            if (formPerfil) {
                formPerfil.addEventListener('submit', function() {
                    var btn = document.getElementById('btn-guardar-perfil');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Guardando...';
                    }
                });
            }

            var formPassword = document.getElementById('form-password-usuario');
            if (formPassword) {
                formPassword.addEventListener('submit', function(e) {
                    var p1 = document.getElementById('nueva_contrasena').value;
                    var p2 = document.getElementById('confirmar_contrasena').value;

                    if (p1 !== p2) {
                        e.preventDefault();
                        if (typeof swal === 'function') {
                            swal('Error de Validación', 'La nueva contraseña y su confirmación no coinciden.', 'warning');
                        } else {
                            alert('La nueva contraseña y su confirmación no coinciden.');
                        }
                        return false;
                    }

                    if (p1.length < 8) {
                        e.preventDefault();
                        if (typeof swal === 'function') {
                            swal('Contraseña Débil', 'La nueva contraseña debe tener al menos 8 caracteres.', 'warning');
                        } else {
                            alert('La nueva contraseña debe tener al menos 8 caracteres.');
                        }
                        return false;
                    }

                    var btn = document.getElementById('btn-guardar-password');
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Actualizando...';
                    }
                });
            }
        });
    </script>
@endsection
