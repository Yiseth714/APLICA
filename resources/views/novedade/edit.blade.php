@extends('layouts.app')

@php
    $titulo = "EDITAR LA NOVEDAD"
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('novedades.update', $novedade->id_novedad) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('novedade.form')
                </div>
            </div>
        </form>

    </section>
@endsection