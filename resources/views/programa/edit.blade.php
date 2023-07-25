@extends('layouts.app')

@php
    $titulo = 'EDITAR PROGRAMA';
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('programas.update', $programa->id_programa) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('programa.form')
                </div>
            </div>
        </form>

    </section>
@endsection