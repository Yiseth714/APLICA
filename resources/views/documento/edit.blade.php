@extends('layouts.app')

@php
    $titulo = 'EDITAR CARGUE DE DOCUMENTO';
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('documentos.update', $documento->id_documento) }}" role="form"
            enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('documento.form')
                </div>
            </div>
        </form>

    </section>
@endsection
