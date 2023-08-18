@extends('layouts.app')

@section('template_title')
    {{ __('Update') }} Planmejoramiento
@endsection

@section('content')
<!-- ============================================================== -->
<!-- Bread crumb and right sidebar toggle -->
<!-- ============================================================== -->
<div class="row page-titles">
    <div class="col-md-12 align-self-center">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}"><strong>Home</strong></a></li>
            <li class="breadcrumb-item"><strong>Comité Organizador</strong></li>
            <li class="breadcrumb-item active">Plan de Mejoramiento</li>
        </ol>
    </div>
</div>
<!-- ============================================================== -->
    <section class="content container-fluid">
        <div class="">
            <div class="col-md-12">

                @includeif('partials.errors')

                <div class="card card-default">
                    <div class="card-header">
                        <span class="card-title">{{ __('Update') }} Planmejoramiento</span>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('planmejoramientos.update', $planmejoramiento->id) }}"  role="form" enctype="multipart/form-data">
                            {{ method_field('PATCH') }}
                            @csrf

                            @include('planmejoramiento.form')

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
