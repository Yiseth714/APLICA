@extends('layouts.app')

@php
    $titulo = "EDITAR GRUPO"
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('grupos.update', $grupo->id_grupo) }}" role="form"
            enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('grupo.form')
                </div>
            </div>
        </form>

    </section>
@endsection

@extends('layouts.app')
