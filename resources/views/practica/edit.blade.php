@extends('layouts.app')

@section('template_title')
    {{ __('Update') }} Practica
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="">
            <div class="col-md-12">

                @includeif('partials.errors')

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Update') }} Practica</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('practicas.update', $practica->id) }}"  role="form" enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
                            @csrf

                            @include('practica.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
