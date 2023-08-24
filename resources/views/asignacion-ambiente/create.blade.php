@extends('layouts.app')

@section('template_title')
    {{ __('Create') }} Asignacion Ambiente
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">

                @includeif('partials.errors')

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Create') }} Asignacion Ambiente</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('asignacion-ambientes.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf

                            @include('asignacion-ambiente.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
