@extends('layouts.bookings')

@section('meta-tags')
  <title>Reservas en Línea | Skydive Cuautla</title>
  <meta name="description" content="Reserva con nosotros a través de nuestro Sistema en Línea">
@stop

@section('content')
<header class="main-header no-margin-bottom" style="background-color: darkgray;">
    <div class="container">
        <h1 class="page-title">Reservación en Línea</h1>

        <ol class="breadcrumb pull-right">
            <li><a href="/">{{ trans('titles.home') }}</a></li>
            <li class="active">{{ trans('titles.bookings') }}</li>
        </ol>
    </div>
</header>

<div class="container">
    <h2 class=" animated fadeInUp animation-delay-14">Elige cualquiera de nuestras 3 Zonas de Salto:</h2>
    <hr class="dotted">
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-sm-6 col-md-4">
                    <div class="panel panel-default panel-card wow fadeInRight animation-delay-2" style="visibility: visible; animation-name: fadeInRight;">
                        <div class="panel-heading">
                            <img src="{{ asset('img/thumbnails/pag_cuautla.jpg') }}">
                        </div>
                        <div class="panel-figure">
                            <img class="img-responsive img-circle" src="{{ asset('img/logos/cuautla/logo_imagotype_cuautla.png') }}">
                        </div>
                        <div class="panel-body text-center">
                            <button class="btn btn-primary btn-ar btn-sm" onclick="window.location.href = '/1/salto';" role="button">Reserva</button>
                            <h4 class="panel-header"><a href="#">Skydive Cuautla</a></h4>
                            <small>20+ Años / 17,000 pies / Zona Premium</small>
                        </div>
                        <div class="panel-thumbnails">
                            <div class="row">
                                <div class="col-xs-12">
                                    <p class="text-center">
                                        "Zona de Renombre Mundial, ve como los mejores paracaidistas de México hacen cosas increibles en el aire."
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="panel panel-default panel-card wow fadeInRight animation-delay-2" style="visibility: visible; animation-name: fadeInRight;">
                        <div class="panel-heading">
                            <img src="{{ asset('img/thumbnails/pag_puebla.jpg') }}">
                        </div>
                        <div class="panel-figure">
                            <img class="img-responsive img-circle" src="{{ asset('img/logos/puebla/logo_imagotype_puebla.png') }}">
                        </div>
                        <div class="panel-body text-center">
                            <button class="btn btn-danger btn-ar btn-sm" onclick="window.location.href = '/2/salto';" role="button">Reserva</button>
                            <h4 class="panel-header"><a href="#" style="color: darkred;">Skydive Puebla</a></h4>
                            <small>Zona Moderna / 15,000 pies / Parque Xtremo </small>
                        </div>
                        <div class="panel-thumbnails">
                            <div class="row">
                                <div class="col-xs-12">
                                    <p class="text-center">
                                        "Nuestra Zona de Salto en Puebla es la más moderna de México, salta a 15,000 pies sobre el nivel del mar."
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="panel panel-default panel-card wow fadeInRight animation-delay-2" style="visibility: visible; animation-name: fadeInRight;">
                        <div class="panel-heading">
                            <img src="{{ asset('img/thumbnails/pag_puerto.jpg') }}">
                        </div>
                        <div class="panel-figure">
                            <img class="img-responsive img-circle" src="{{ asset('img/logos/puerto/logo_imagotipe_puerto.png') }}">
                        </div>

                        <div class="panel-body text-center">
                            <button class="btn btn-warning btn-ar btn-sm" onclick="window.location.href = '/3/salto';" role="button">Reserva</button>

                            <h4 class="panel-header"><a href="#" style="color: orange;">Skydive Puerto Escondido</a></h4>
                            <small>Zona Vacacional / 13,000 pies / Playa, Sol y Arena</small>
                        </div>
                        <div class="panel-thumbnails">
                            <div class="row">
                                <div class="col-xs-12">
                                    <p class="text-center">
                                        "Vive la experiencia en Pto. Escondido, con una caída libre de 60 segundos y una vista hermosa del Oceano Pacífico."
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div style="min-height: 200px"></div>

@endsection
