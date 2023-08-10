@extends('layouts.app')

@php
    $titulo = 'EDITAR REGLAMENTO';
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('reglamentos.update', $reglamento->id_reglamento) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('reglamento.form')
                </div>
            </div>
        </form>

    </section>
@endsection