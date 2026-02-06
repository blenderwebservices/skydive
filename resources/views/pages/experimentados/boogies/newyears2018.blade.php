@extends('layouts.main')

@section('meta-tags')
  <title>Boogie de Año Nuevo 2017-2018 | Skydive Cuautla</title>
  <meta name="description" content="El evento de paracaidismo en México más esperado del año, ven y conoce las hermosas costas Oaxaquenses junto a más de 200 paracaidistas de todo el mundo.">
@stop

@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('boogies.title') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('boogies.title') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-boogie ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- SIDEBAR -->
            @include('parts.experimentados.sidebar')

                    <!-- CONTENT -->
            <div class="col-md-9">

                <div class="row">

                    <!-- BOOGIE BLOCK -->
                    <div class="col-log-12 text-justify" id="boogie">
                        <div class="row text-center">
                            <img src="{{ asset('img/boogie/NY2018/Boogie_web2.png') }}" class="img-responsive" alt="Boogie Logo">
                        </div>
                        <p class="lead lead-sm text-justify alert alert-info">
                            Skydive Cuautla organiza varios Boogies durante todo el año y es host de eventos internacionales.
                        </p>
                        <div class="content-box box-default">
                            <div class="row">
                                <div class="col-md-12">
                                    <p>Puerto Escondido, Oaxaca.</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12" style="max-height: 100%;">
                                    <h3>Hoteles cerca de la zona de salto</h3>
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m12!1m8!1m3!1d1919.0514329153343!2d-97.05432310003373!3d15.851189994507989!3m2!1i1024!2i768!4f13.1!2m1!1sHoteles+Skydive+Puerto+Escondido%2C+Las+Brisas%2C+Playa+Zicatela%2C+Brisas+de+Zicatela%2C+Oaxaca!5e0!3m2!1ses-419!2smx!4v1476310790763" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <a href="{{ route('boogies.nyear2018.register') }}" class="btn btn-ar btn-primary btn-block lead-lg">
                                        Register
                                    </a>
                                </div>
                            </div>

                        </div>
                        <hr class="dotted">
                    </div>
                </div>


                <hr class="dotted">

                <section class="margin-bottom">

                </section>
            </div>

        </div>
    </div>

@endsection