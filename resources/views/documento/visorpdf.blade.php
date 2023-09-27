@extends('layouts.app')


@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Ayudas</strong></li>
            <li class="breadcrumb-item"><strong>Documentos</strong></li>
            <li class="breadcrumb-item active"><strong>Manuales</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <!-- Row -->
                    {{ $ruta }}
                    <iframe src="{{ $ruta }}" style="position:absolute;right:0; width:100%; height:700px; top:0; bottom:0; border: none;"></iframe>
                </div>    
            </div>
        </div>
    </div>
</div>
@endsection

