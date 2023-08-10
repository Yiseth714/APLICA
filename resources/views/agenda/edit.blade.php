@extends('layouts.app')

@php
    $titulo = 'EDITAR AGENDA';
@endphp

@section('content')
    <section class="content container-fluid">

        @includeif('partials.errors')
        <form method="POST" action="{{ route('agendas.update', $agenda->id_agenda) }}"  role="form" enctype="multipart/form-data">
            <div class="card ">
                <div class="card-body">
                    @csrf
                    {{ method_field('PATCH') }}
                    @include('agenda.form')
                </div>
            </div>
        </form>

    </section>
@endsection
