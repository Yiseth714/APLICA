@extends('layouts.app')

@php
    $titulo = "EDITAR AREA"
@endphp

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Asistencia</strong></li>
            <li class="breadcrumb-item active"><strong>Areas</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    {{-- <section class="content container-fluid"> --}}

        @includeif('partials.errors')
        <form method="POST" action="{{ route('areas.update', $area->id_area) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('area.form')
                </div>
            </div>
        </form>
    {{-- </section> --}}
@endsection
