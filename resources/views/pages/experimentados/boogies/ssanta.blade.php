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
                            <div class="col-lg-12">
                                <img src="{{ asset('img/boogie/SS2016/SS_small_long.jpg') }}" class="img-responsive img-rounded" width="100%" height="80%"  alt="Boogie Logo">
                            </div>
                        </div>
                        <div class="content-box box-default">
                            <div class="row">
                                <div class="col-md-12">
                                    <p>Puerto Escondido, Oaxaca.</p>
                                    <p class="text-justify dropcaps">
                                        Ha llegado la hora de empezar a hacer planes para el Boogie de Semana Santa!<br></p>
                                    <p class="text-justify"> Puerto Escondido nos recibe de vuelta lleno de sol y fiesta.
                                        Ven y disfruta de los mejores saltos a 13,000ft. y Early Bird Loads a 17,000f
                                        Las Visuales del pacifico mexicano y la Sierra madre son cosas que recordaras por
                                        siempre, asi como de la mejor convivencia de paracaidistas extranjeros y nacionales
                                        en Mexico, es el pretexto perfecto para escaparse de la rutina diaria y disfrutar
                                        de la paradisiaca costa chica de Oaxaca.<br></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <button class="btn btn-ar btn-default btn-block lead-lg">
                                        Registrarse
                                    </button>
                                </div>
                            </div>

                            <!-- ORGANIZERS -->
                            <hr class="dotted">
                            <h4>Organizadores Invitados</h4>
                            <div class="row">
                                <!-- ANTONIO MONTANO-->
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/Eren.jpg') }}" alt="" >
                                    </a>
                                    <p>Eren Sanchez</p>
                                </div>

                                <!-- REMI ANGELI-->
                                <div class="col-xs-6 col-md-4 text-center">
                                    <a href="#" class="thumbnail">
                                        <img src="{{ asset('img/boogie/organizers/RemiA_small.jpg') }}" alt="">
                                    </a>
                                    <p>Remi Angeli</p>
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