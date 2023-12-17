@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif
    @foreach(explode(' ',Auth::user()->name) as $row[])
    @endforeach
    
    @if ($message = Session::get('info'))
        <div class="alert alert-info" id="info-message">
            <p>{{ $message }}</p>
        </div>
    @endif
    <script>
        setTimeout(function() {
            document.querySelectorAll('.alert.alert-info').forEach(function(element) {
                element.style.display = 'none';
            });
        }, 5000);
    </script>


    <h4 class="card-title"><b>Bienvenido(a)</b></h4>
    <h5 class="card-subtitle ">{{ __('Hola '.$row[0].' has iniciado sesión') }}</h5>
    <br>

    <div class="row justify-content-center">
        <div class="col-md-12">
            <!-- ============================================================== -->
            <!-- Carusel -->
            <!-- ============================================================== -->
                <div class="col-lg-12">
                    <div id="carouselExampleIndicators3" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            <li data-target="#carouselExampleIndicators3" data-slide-to="0" class="active"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="1"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="2"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="3"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="4"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="5"></li>
                        </ol>
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img1.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Construyendo el Futuro</h3>
                                    <p>Centro de Automatización Industrial - Regonal Caldas</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img2.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Formación en la Creatividad e Innovación</h3>
                                    <p>Centro de Automatización Industrial - Regonal Caldas</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img3.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Crecimiento y Oportunidad</h3>
                                    <p>Centro de Automatización Industrial - Regonal Caldas</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img4.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Tecnología de Punta</h3>
                                    <p>Centro de Automatización Industrial - Regonal Caldas</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img5.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Apoyo al Sector Empresarial</h3>
                                    <p>Centro de Automatización Industrial</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img6.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Un mundo de oportunidades</h3>
                                    <p>Centro de Automatización Industrial - Regonal Caldas</p>
                                </div>
                            </div>
                        </div>
                        <a class="carousel-control-prev" href="#carouselExampleIndicators3" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Anterior</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleIndicators3" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Siguiente</span>
                        </a>
                    </div>
                </div>
                
            </div>
        </div>

    </div>

</div>
@endsection
