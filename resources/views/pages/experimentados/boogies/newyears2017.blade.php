@extends('layouts.main')

@section('title', 'New Year\' Boogie 2015')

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
                            <img src="{{ asset('img/boogie/NY2017/Boogie_web2.png') }}" class="img-responsive" alt="Boogie Logo">
                        </div>
                        <p class="lead lead-sm text-justify alert alert-info">
                            Skydive Cuautla organiza varios Boogies durante todo el año y es host de eventos internacionales.
                        </p>
                        <div class="content-box box-default">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="{{ asset('img/boogie/NY2017/Boogie_web1.png') }}" alt="" class="img-responsive">
                                </div>
                                <div class="col-md-8">
                                    <p>Puerto Escondido, Oaxaca.</p>
                                    <p class="text-justify dropcaps">
                                        Boasted with turbine aircraft this boogie along with world class organizers
                                        make sure you have an amazing time up in the air and down.<br></p>
                                    <p class="text-justify">    Puerto Escondido is a remote little paradise in México that defies its counterparts
                                        as it caters to the likes of back-packers, fishermen, surfers, tourists, and for
                                        the past 20 years, skydivers. Puerto Escondido feels like México with its humble
                                        architecture, hospitality, and food, and makes the perfect location with its huge,
                                        white sandy beach landing areas for the perfect boogie!.<br></p>
                                    <p class="text-justify">The nightly shenanigans around town give a special flavor to some of the Early Bird
                                        loads at 17000Ft. There´s so many things that have been told about this boogie,
                                        legends, romance friendships and lots more are born in Puerto Escondido. Make
                                        sure to be part of this Unique High Altitude Boogie.<br></p>
                                    <p class="text-justify">Mark your calendars call your travel agency and get ready to have a blast.
                                        This Boogie is the perfect opportunity to start the new year with the right
                                        attitude, doing what we love.<br></p>
                                    <p class="text-justify">Have fun on our night trip to the lagoon Manialtepec (phosphorescence), share
                                        with other skydivers on our scheduled daily dinners in different restaurants
                                        of typical Mexican and international food and get the new year by with our
                                        traditional White party!<br></p>
                                    <p class="text-justify">A unique drop zone facilities focused  to conserve  non-renewable energy,
                                        and support biological conservation, outside shower, restaurant,  shaded
                                        packing area  & manifest  hut, all this beautifully landscaped that adds
                                        to the essence of Mexican paradise will be our host.<br></p>
                                    <p class="text-justify">*Guaranteed great weather with its huge golden sandy beach landing area
                                        and a helpful staff is waiting for you*
                                    </p>
                                    <p></p>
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
                                    <button class="btn btn-ar btn-default btn-block lead-lg">
                                        Register
                                    </button>
                                    <p class="text-danger text-center lead">** El Registro en Linea ha sido deshabilitado, por favor dirigirse directamente a la zona de salto. ***</p>
                                    <p class="text-danger text-center lead">** The Online Registration has been disabled, please refer directly to the dropzone. ***</p>
                                </div>
                            </div>

                            <!-- ORGANIZERS --
                            <hr class="dotted">
                            <h4>Organizadores Invitados</h4>
                            <div class="row">
                                <!-- ANTONIO MONTANO--
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/AntonioM_Small.jpg') }}" alt="" >
                                    </a>
                                    <p>Antonio Montaño</p>
                                </div>

                                <!-- FERNANDO GALLEGOS --
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/FernandoG_small.jpg') }}" alt="">
                                    </a>
                                    <p>Fernando Gallegos</p>
                                </div>

                                <!-- JESS HARPER--
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/JessH_small.jpg') }}" alt="">
                                    </a>
                                    <p>Jess Harper</p>
                                </div>

                                <!-- JOSE ALEJANDRO NOVOA --
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/JoseANovoa_small.jpg') }}" alt="">
                                    </a>
                                    <p>Jose Alejandro Novoa</p>
                                </div>

                                <!-- KARINE PROVOST --
                                <div class="col-xs-6 col-md-4 text-center text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/KarineP_small.jpg') }}" alt="">
                                    </a>
                                    <p >Karine Provost</p>
                                </div>

                                <!-- LUIS PRINETTO --
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/LuisP_small.jpg') }}" alt="">
                                    </a>
                                    <p>Luis Prinetto</p>
                                </div>

                                <!-- MARTIN LEMAY--
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/MartinL_small.png') }}" alt="">
                                    </a>
                                    <p>Martin Lemay</p>
                                </div>

                                <!-- NORMAN KENT
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="img/boogie/organizers/NormanK_small.jpg" alt="">
                                    </a>
                                    <p>Norman Kent</p>
                                </div>--

                                <!-- REMI ANGELI--
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/RemiA_small.jpg') }}" alt="">
                                    </a>
                                    <p>Remi Angeli</p>
                                </div>

                                <!-- ROBERTA MANCINO --
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/RobertaM_small.jpg') }}" alt="">
                                    </a>
                                    <p>Roberta Mancino</p>
                                </div>

                                <!-- VINCENT LEMAY--
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/VincentL_small.jpg') }}" alt="">
                                    </a>
                                    <p>Vincent Lemay</p>
                                </div>

                            </div>
                            -->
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