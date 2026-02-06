@extends('layouts.main')

@section('meta-tags')
  <title>Programa Synergy: Por el Paracaidismo Femenil | Skydive Cuautla</title>
  <meta name="description" content="Creemos en la necesidad de incentivar este deporte a las mujeres de méxico y el mundo, preguntanos y conoce más sobre esta iniciativa.">
@stop
@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('divers.synergy') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.divers') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-prodivers ar-intro-product" style="margin-bottom: 20px;">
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
                    <div class="col-md-12 text-center">
                        <img class="img-responsive" src="{{ asset('img/synergy/synergy_logo_medium.png') }}" style="margin: 0 auto;">
                    </div>
                    <div class="col-md-7">
                        <h2 class="right-line">{{ trans('divers.sy_about') }}</h2>
                        <p class="text-justify">{{ trans('divers.sy_des') }}</p>
                        <h2 class="right-line">{{ trans('divers.sy_sel') }}</h2>
                        <p class="text-justify">
                            {{ trans('divers.sy_sel1') }}
                        </p>
                        <p class="text-justify" >
                            {{ trans('divers.sy_sel2') }}
                        </p>
                        <p class="text-justify alert alert-warning">
                            {{ trans('divers.sy_sel3') }}
                        </p>

                    </div>
                    <div class="col-md-5">
                        <h2 class="right-line"> </h2>
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                                        {{ trans('divers.sy_ob') }}
                                    </a>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <p>{{ trans('divers.sy_ob1') }}</p>
                                        <ul>
                                            <li>{{ trans('divers.sy_ob2') }}</li>
                                            <li>{{ trans('divers.sy_ob3') }}</li>
                                            <li>{{ trans('divers.sy_ob4') }}</li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading panel-heading-link">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" class="collapsed">
                                        {{ trans('divers.sy_team') }}
                                    </a>
                                </div>
                                <div id="collapseTwo" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <p class="text-justify">{{ trans('divers.sy1') }}</p>
                                        <p class="text-justify">{{ trans('divers.sy2') }}</p>
                                        <ul>
                                            <li>{{ trans('divers.sy3') }}</li>
                                            <li>{{ trans('divers.sy4') }}</li>
                                            <li>{{ trans('divers.sy5') }}</li>
                                            <li>{{ trans('divers.sy6') }}</li>
                                            <li>{{ trans('divers.sy7') }}</li>
                                        </ul>
                                    </div>
                                </div>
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