@extends('layouts.app')

@php
    $titulo = "FORMULARIO PARA LA CREACIÓN DE UNA NUEVA FICHA ACADÉMICA"
@endphp

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                @includeif('partials.errors')
                <div class="card card-default">
                    <div class="card-body"> 
                        <form method="POST" action="{{ route('fichaacademicas.store') }}"  role="form" enctype="multipart/form-data">
                            @csrf
                            @include('fichaacademica.form')    
                        </form>
                        <br>
                        <form action="{{route('fichaacademicas.formularioDf14')}}" method="POST"  enctype="multipart/form-data">
                            <div class="card-header bg-info">
                                <h4 class="m-b-0 text-white">Crear ficha a través del DF-14</h4>
                            </div>
                            <br>
                            @csrf
                            <button type="submit" class="btn btn-circle btn-info float-right mr-2" title="Guardar"><i
                                class="fa fa-save"></i></button>
                            <div class="row p-t-20">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label> Documento DF-14</label>
                                        <h6 class="card-title">(Carga acá tú documento)</h6>
                                        <input type="file" id="input-file-now" class="dropify" name="file" required />
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
