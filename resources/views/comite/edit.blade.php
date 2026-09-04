@extends('layouts.app')

@php
    $titulo = 'EDITAR COMITÉ';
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
                <li class="breadcrumb-item active"><strong>Comité</strong></li>
            </ol>
        </div>
    </div>
    <!-- ============================================================== -->
    @includeif('partials.errors')
    <form method="POST" action="{{ route('comites.update', $comite->id_comite) }}" role="form"
        enctype="multipart/form-data" id="form-comite">
        <div class="card ">
            <div class="card-body">
                @csrf
                {{ method_field('PATCH') }}
                @include('comite.form')
            </div>
        </div>
    </form>
@endsection
