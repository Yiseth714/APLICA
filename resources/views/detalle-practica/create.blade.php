@extends('layouts.app')
@php
 $titulo = "FORMULARIO DE ASIGNACIÓN DE PRACTICAS";    
@endphp
@section('content')
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item"><a href="{{ route('detalle-practica.index') }}"><strong>
                            practica aprendices</strong></a></li>
                <li class="breadcrumb-item active"><strong>Asignar practica a un aprendiz </strong></li>
                </li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            @includeif('partials.errors')
            <div class="card card-default">
                <div class="card-body">
                    <form method="POST" action="{{ route('detalle-practica.store') }}" role="form"
                        enctype="multipart/form-data">
                        @csrf
                        @include('detalle-practica.form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
