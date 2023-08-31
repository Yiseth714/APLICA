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
    {{-- <section class="content container-fluid"> --}}

        @includeif('partials.errors')
        <form method="POST" action="{{ route('user.update', $user->id) }}" role="form" enctype="multipart/form-data">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="float-right">
                                <a href="{{ route('user.edit', $user->id) }}"
                                    class="btn btn-circle btn-success float-right mr-2" title="Editar"
                                    data-placement="left"><i class="fa fa-edit"></i></a>
                            </div>


                            <h4 class="card-title"><b>INFORMACIÓN DE TÚ REGISTRO</b></h4>
                            <h6 class="card-subtitle">Gestión de usuarios registrados en el sistema</h6>

                            {{-- Mensaje flotante de actulización de algún registro --}}
                            @if ($message = Session::get('success'))
                                <div class="alert alert-success" id="success-message">
                                    <p>{{ $message }}</p>
                                </div>
                            @endif
                            <script>
                                setTimeout(function() {
                                    document.querySelectorAll('.alert.alert-success').forEach(function(element) {
                                        element.style.display = 'none';
                                    });
                                }, 5000);
                            </script>

                            <div class="row">
                                <!-- Row -->
                                {{-- <div class="row p-t-20"> --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nombre y Apellidos</label>
                                            {{ Form::text('id_usuario', $user->name, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Número de Identificación</label>
                                            {{ Form::text('id_usuario', $user->id_usuario, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
                                        </div>
                                    </div>
                                {{-- </div> --}}

                                {{-- <div class="row p-t-20"> --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Correo Electrónico</label>
                                            {{ Form::text('id_usuario', $user->email, ['class' => 'form-control' . ($errors->has('id_usuario') ? ' is-invalid' : ''), 'placeholder' => '', 'disabled']) }}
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
