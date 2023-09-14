@extends('layouts.app')

@php
    $titulo = 'EDITAR PRÁCTICA';
@endphp

@section('content')
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
                <li class="breadcrumb-item">Seguimiento a prácticas<strong></strong></li>
                <li class="breadcrumb-item active"><strong>Editar Práctica</strong></li>
            </ol>
        </div>
    </div>
    
    @includeif('partials.errors')
    <form method="POST" action="{{ route('practicas.update', $practica->id_practica) }}" role="form"
        enctype="multipart/form-data">
        <div class="card ">
            <div class="card-body">
                @csrf
                {{ method_field('PATCH') }}
                @include('practica.form')
            </div>
        </div>
    </form>
@endsection
