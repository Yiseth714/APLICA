@extends('layouts.app')

@php
    $titulo = "ESCANER CODIGO QR "
@endphp

@section('content')
    <section class="content container-fluid">
        <form action="" method="POST"  enctype="multipart/form-data">
            <div class="card-header bg-success">
                <h4 class="m-b-0 text-white">Lectura de codigo QR para asistencia formativa</h4>
            </div>
            <br>
            @csrf
            <a href="{{ route('asistencias.index') }}" class="btn btn-circle btn-success float-right mr-2" data-placement="left" title="Regresar"><i class="fa fa-undo"></i></a>
            <div class="row p-t-20">
                <div class="col-md-6">
                    <div class="form-group">
                        <label> Coloca el codigo QR que aparece en tu carnet frente a la camara de lectura</label>
                        <h6 class="card-title">(QR)</h6>

                       
                        <video id="preview"></video>
                        
                    </div>
                </div>
            </div>
        </form>
    </section>
@endsection