@extends('layouts.app')

@php
    $filtro = 'Reglamentos';
@endphp

@php
    $status_at = 'Reglamentos';
@endphp

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Comité Organizador</strong></li>
            <li class="breadcrumb-item active"><strong>Reglamento</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="float-right">
                        <a href="{{ route('reglamentos.create') }}" class="btn btn-circle btn-success float-right"
                            data-placement="left" title="Crear nuevo reglamento"><i class="fa fa-fw fa-file"></i></a>
                        @include('general.filtros.index')
                    </div>

                    <h4 class="card-title"><b>FORMULARIO DE REGLAMENTOS</b></h4>
                    <h6 class="card-subtitle">Normas que regulan los derechos y deberes del aprendiz</h6>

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

                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered"
                            cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    {{-- <th>No</th> --}}
                                    <th>Id Reglamento</th>
                                    <th>Capitulo</th>
                                    <th>Articulo</th>
                                    <th>Descripcion</th>
                                    <th>Modificado</th>
                                    <th>Estado</th>

                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reglamentos as $reglamento)
                                    <tr>
                                        {{-- <td>{{ ++$i }}</td> --}}

                                        <td>{{ $reglamento->id_reglamento }}</td>
                                        <td>{{ $reglamento->capitulo }}</td>
                                        <td>{{ $reglamento->articulo }}</td>
                                        <td>{{ $reglamento->descripcion }}</td>
                                        <td>{{ $reglamento->usermod_at }}</td>
                                        <td>{{ $reglamento->status_at === 'A' ? 'Activo' : 'Inactivo' }}</td>

                                        <td>
                                            <div style="text-align:right">
                                                <a href="{{ route('reglamentos.show', $reglamento->id_reglamento) }}"><i
                                                        class="fa fa-fw fa-eye"
                                                        style="font-size:20px;color:#145da7;"></i></a>
                                                <a href="{{ route('reglamentos.edit', $reglamento->id_reglamento) }}"><i
                                                        class="fa fa-fw fa-edit"
                                                        style="font-size:20px;color:#df8b08;"></i></a>
                                                <a href=""
                                                    onClick="updateStatus('updateStatusRegla', {{ $reglamento->id_reglamento }})"><i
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
