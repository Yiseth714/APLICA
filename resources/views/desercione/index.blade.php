@extends('layouts.app')

@php
    $filtro = 'Deserciones';
@endphp

@php
    $status_at = 'Deserciones';
@endphp


@section('content')
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><strong>Ruta de deserción</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title"><b>FORMULARIO RUTA DE DESERCIÓN DE LOS APRENDICES</b></h4>
                    <h6 class="card-subtitle">Seguimiento aprendices</h6>

                    @if ($message = Session::get('danger'))
                        <div class="alert alert-danger" id="danger-message">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <script>
                        setTimeout(function() {
                            document.querySelectorAll('.alert.alert-danger').forEach(function(element) {
                                element.style.display = 'none';
                            });
                        }, 5000);
                    </script>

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
                    </script>&nbsp;&nbsp;&nbsp;

                    <div class="table-responsive m-t-40 pb-2">
                        <table id="example23" class="display nowrap table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>

                                    <th><b>Id Ruta Desercion</b></th>
                                    <th><b>Usuario</b></th>
                                    <th><b>Situación de riesgo</b></th>
                                    <th><b>Causa de la situación de riesgo</b></th>
                                    <th><b>¿Escaló el caso?</b></th>
                                    <th><b>Persona a quien se escaló el caso</b></th>
                                    <th><b>Acciones adelantadas</b></th>
                                    <th><b>Estado aprendiz final trimestre</b></th>
                                    <th><b>Modificado</b></th>
                                    <th><b>Estado</b></th>
                                    <th style="text-align:center;"><b>Acciones</b></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($deserciones as $desercione)
                                    <tr>

                                        <td>{{ $desercione->id_desercion }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->id_usuario }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->situacion_riesgo }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->causa_situacion_riesgo }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->escala_caso === 'S' ? 'Sí' : 'No' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->persona_recibe_caso }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->acciones_adelantadas }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->estado_aprendiz_final_trimestre }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->usermod_at }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>{{ $desercione->status_at === 'A' ? 'Activo' : 'Inactivo' }}&nbsp;&nbsp;&nbsp;</td>
                                        <td>
                                            <div style="text-align:center">
                                                <a href="{{ route('deserciones.show', $desercione->id_desercion) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('deserciones.edit', $desercione->id_desercion) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusDese', {{ $desercione->id_desercion }})"><i
                                                        class="fa fa-fw fa-trash"
                                                        style="font-size:20px;color:#C14061;"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
