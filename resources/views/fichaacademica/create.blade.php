@extends('layouts.app')

@php
    $titulo = "FORMULARIO PARA LA CREACIÓN DE UNA NUEVA FICHA ACADÉMICA"
@endphp

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                @includeif('partials.errors')
                <div class="card card-default">
                    <div class="card-body"> 
                        <form method="POST" action="{{ route('fichaacademicas.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            @include('fichaacademica.form')    
                        </form>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
