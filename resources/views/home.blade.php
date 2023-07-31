@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <!-- ============================================================== -->
            <!-- Stats box indicadores -->
            <!-- ============================================================== -->
            <div class="row">
                <div class="col-lg-3">
                    <div class="card bg-info">
                        <div class="card-body">
                            <div class="d-flex no-block">
                                <div class="m-r-20 align-self-center"><img src="assets/images/icon/income-w.png" alt="Income" /></div>
                                <div class="align-self-center">
                                    <h6 class="text-white m-t-10 m-b-0">Total Income</h6>
                                    <h2 class="m-t-0 text-white">953,000</h2></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card bg-success">
                        <div class="card-body">
                            <div class="d-flex no-block">
                                <div class="m-r-20 align-self-center"><img src="assets/images/icon/expense-w.png" alt="Income" /></div>
                                <div class="align-self-center">
                                    <h6 class="text-white m-t-10 m-b-0">Total Expense</h6>
                                    <h2 class="m-t-0 text-white">236,000</h2></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card bg-primary">
                        <div class="card-body">
                            <div class="d-flex no-block">
                                <div class="m-r-20 align-self-center"><img src="assets/images/icon/assets-w.png" alt="Income" /></div>
                                <div class="align-self-center">
                                    <h6 class="text-white m-t-10 m-b-0">Total Assets</h6>
                                    <h2 class="m-t-0 text-white">987,563</h2></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card bg-danger">
                        <div class="card-body">
                            <div class="d-flex no-block">
                                <div class="m-r-20 align-self-center"><img src="assets/images/icon/staff-w.png" alt="Income" /></div>
                                <div class="align-self-center">
                                    <h6 class="text-white m-t-10 m-b-0">Total Staff</h6>
                                    <h2 class="m-t-0 text-white">987,563</h2></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- Carusel -->
            <!-- ============================================================== -->
            <div class="card">
                <div class="card-header">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    @foreach(explode(' ',Auth::user()->name) as $row[])
                    @endforeach
                </div>

                <div class="col-lg-12">
                    <h4 class="card-title"><b>{{ __('Hola '.$row[0].' has iniciado sesión') }}</b></h4>
                    <h5 class="card-subtitle"><b>Bienvenido(a)</b></h5>
                    <div id="carouselExampleIndicators3" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            <li data-target="#carouselExampleIndicators3" data-slide-to="0" class="active"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="1"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="2"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="3"></li>
                            <li data-target="#carouselExampleIndicators3" data-slide-to="4"></li>
                        </ol>
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img_1.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Construyendo el Futuro</h3>
                                    <p>Centro de Automatización Industrial</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img_2.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Formación en la Creatividad e Innovación</h3>
                                    <p>Centro de Automatización Industrial</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img_3.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Crecimiento y Oportunidad</h3>
                                    <p>Centro de Automatización Industrial</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img_4.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Tecnología de Punta</h3>
                                    <p>Centro de Automatización Industrial</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img class="img-responsive" src="{{ asset('assets/images/big/img_5.jpg') }}" alt="">
                                <div class="carousel-caption d-none d-md-block">
                                    <h3 class="text-white">Apoyo al Sector Empresarial</h3>
                                    <p>Centro de Automatización Industrial</p>
                                </div>
                            </div>
                        </div>
                        <a class="carousel-control-prev" href="#carouselExampleIndicators3" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleIndicators3" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
