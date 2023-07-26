@extends('layouts.app')

@php
    $titulo = "EDITAR AREA"
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('areas.update', $area->id_area) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('area.form')
                </div>
            </div>
        </form>

    </section>
@endsection
