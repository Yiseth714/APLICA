@extends('layouts.app')

@php
    $titulo = "IMPORTAR FICHA ACADEMICA DESDE FD14"
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('fichaacademicas.show', $fichaacademica->id_ficha_academica) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    
                    <!-- AQUI VA: Codificacion formulario importar ficha  --> 
                    <!-- ************************************************************************* -->

                </div>
            </div>
        </form>

    </section>
@endsection