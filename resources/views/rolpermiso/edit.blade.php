@extends('layouts.app')

@php
    $titulo = "EDITAR ROLPERMISO"
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('rolpermisos.update', $rolpermiso->id) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('rolpermiso.form')
                </div>
            </div>
        </form>

    </section>
@endsection