@extends('layouts.app')

@php
    $titulo = 'EDITAR REGLAMENTO';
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
    {{-- <section class="content container-fluid"> --}}

    @includeif('partials.errors')
    <form method="POST" action="{{ route('reglamentos.update', $reglamento->id_reglamento) }}" role="form"
        enctype="multipart/form-data">
        <div class="card ">
            <div class="card-body">
                @csrf
                {{ method_field('PATCH') }}
                @include('reglamento.form')
            </div>
        </div>
    </form>
    {{-- </section> --}}
@endsection
