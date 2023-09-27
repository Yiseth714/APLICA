@extends('layouts.app')


@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Documentos</strong></li>
            <li class="breadcrumb-item active"><strong>Visor</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="float-right">
                    <a href="{{ route('users.viewer') }}" class="btn btn-circle btn-success float-right"
                        data-placement="left" title="Crear nueva cuenta"><i class="fa fa-fw fa-search"></i></a>
                </div>
                <h4 class="card-title"><b>VISOR DE DOCUMENTOS</b></h4>
                <h6 class="card-subtitle">Manual Técnico</h6>
                <div class="row">
                    <!-- Row -->
                    <iframe src="https://www.w3docs.com" style="position:absolute;right:0; top:0; bottom:0; width:100%; border: none;"></iframe>
                </div>    
            </div>
        </div>
    </div>
</div>
@endsection

