@extends('layouts.app')

@php
    $titulo = "FORMULARIO PARA LA CREACIÓN DE UN NUEVO DOCUMENTO"
@endphp

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                @includeif('partials.errors')
                <div class="card card-default">
                    <div class="card-body">
                        <form method="POST" action="{{ route('documentos.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            @include('documento.form')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
