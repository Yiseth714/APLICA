@extends('layouts.app')

@php
    $titulo = "FORMULARIO PARA CREAR EL TIPO DE NOVEDAD"
@endphp

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                @includeif('partials.errors')
                <div class="card card-default">
                    <div class="card-body">
                        <form method="POST" action="{{ route('tiponovedades.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            @include('tiponovedade.form')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection