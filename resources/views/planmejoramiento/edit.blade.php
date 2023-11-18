@extends('layouts.app')

@php
    $titulo = "EDITAR PLAN DE MEJORAMIENTO";
    $modo = "Editar";
@endphp

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Comité</strong></li>
            <li class="breadcrumb-item active"><strong>Plan de Mejoramiento</strong></li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->

        @includeif('partials.errors')
        <form method="POST" action="{{ route('planmejoramientos.update', $planmejoramiento->id_plan_mejoramiento) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('planmejoramiento.form')
                </div>
            </div>
        </form>
@endsection