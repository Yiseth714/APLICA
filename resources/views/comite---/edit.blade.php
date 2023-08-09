@extends('layouts.app')

@php
    $titulo = 'EDITAR COMITÉ';
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('comites.update', $comite->id_comite) }}" role="form"
            enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('comite.form')
                </div>
            </div>
        </form>

    </section>
@endsection
