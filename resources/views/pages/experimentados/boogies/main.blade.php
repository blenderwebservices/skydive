@extends('layouts.main')

@section('title', 'Boogies')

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
                            <!--<img src="{{ asset('img/boogie/boogietitle_black.jpg') }}" class="img-responsive" alt="Boogie Logo">-->
                        </div>
                        <p class="lead lead-sm text-justify alert alert-info">
                            Skydive Cuautla organiza varios Boogies durante todo el año y es host de eventos internacionales.
                        </p>
                        <div class="content-box box-default">
                            <div class="col-lg-4">
                                <img class="img-responsive img-rounded" src="{{ asset('img/boogie/NY2018/Boogie_web2.png') }}">
                            </div>
                            <div class="col-lg-8">
                                <h3>New Years Beach Boogie 2018</h3>
                                <h4>27 Dec 2017 - 02 Jan 2018</h4>
                                <p> at <a href="http://www.skydivepuertoescondido.com">Skydive Puerto Escondido</a>, Playa Zicatela, Oaxaca, Mexico.</p>
                                <a href="{{ route('boogies.nyear2018') }}">Ver Mas</a>
                            </div>
                        </div>
                        <hr class="dotted">
                        <div class="content-box box-default">
                            <div class="col-lg-4">
                                <img class="img-responsive img-rounded" src="{{ asset('img/boogie/NY2017/Boogie_web1.png') }}">
                            </div>
                            <div class="col-lg-8">
                                <h3>New Years Beach Boogie 2017</h3>
                                <h4>28 Dec 2016 - 03 Jan 2017</h4>
                                <p> at <a href="http://www.skydivepuertoescondido.com">Skydive Puerto Escondido</a>, Playa Zicatela, Oaxaca, Mexico.</p>
                                <a href="{{ route('boogies.nyear2017') }}">Ver Mas</a>
                            </div>
                        </div>
                        <hr class="dotted">
                        <div class="content-box box-default">
                            <div class="col-lg-4">
                                <img class="img-responsive img-rounded" src="{{ asset('img/boogie/SS2016/SS_small.jpg') }}">
                            </div>
                            <div class="col-lg-8">
                                <h3>Boogie Semana Santa 2016</h3>
                                <h4>21 Mar 2016 - 27 Mar 2016</h4>
                                <p> Ha llegado la hora de empezar a hacer planes para el Boogie de Semana Santa! </p>
                                <a href="{{ route('boogies.ssanta') }}">Ver Mas</a>
                            </div>
                        </div>
                        <hr class="dotted">
                        <div class="content-box box-default">
                            <div class="col-lg-4">
                                <img class="img-responsive img-rounded" src="{{ asset('img/boogie/boogie_promo_big.png') }}">
                            </div>
                            <div class="col-lg-8">
                                <h3>Boogie Año Nuevo 2015-2016</h3>
                                <h4>27 Dic 2015 - 02 Ene 2016</h4>
                                <p>Boasted with turbine aircraft this boogie along with world class organizers make sure you have an amazing time up in the air and down.</p>
                                <a href="{{ route('boogies.anuevo') }}">Ver Mas</a>
                            </div>
                        </div>
                    </div>
                </div>


                <hr class="dotted">

                <section class="margin-bottom">

                </section>
            </div>

        </div>
    </div>

@endsection