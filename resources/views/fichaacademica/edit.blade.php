@extends('layouts.app')

@php
    $titulo = "EDICIÓN DE LA FICHA ACADÉMICA"
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('fichaacademicas.update', $fichaacademica->id_ficha_academica) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('fichaacademica.form')
                </div>
            </div>
        </form>

    </section>
@endsection