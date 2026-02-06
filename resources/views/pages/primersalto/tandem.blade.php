@extends('layouts.main')


@section('meta-tags')
  <title>Primer Salto en Paracaídas, Tandem | Skydive Cuautla</title>
  <meta name="description" content="Vive el salto en paracaídas más seguro  en Skydive Cuautla, acompañado de un instructor certificado internacionalmente ¡No esperes más  y haz el salto tandem!">
@stop

@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('primersalto.tandem') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.fjump') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-tandem ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>


    <div class="container">
        <div class="row">
            @include('parts.primersalto.sidebar')

            <div class="col-md-9">

                <div class="tab-content margin-top">

                    <!-- TANDEM BLOCK -->
                    <div class="row" id="tandem">
                        <div class="">
                            <hr class="dotted">
                            <div class="tab-content">
                                <div class="tab-pane active" id="mac">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <ul class="list-unstyled hand-list">
                                                <li class="wow fadeInLeft animation-delay-2 text-center" style="visibility: visible; animation-name: fadeInLeft;">
                                                    <h1 class="handwriting no-margin">{{ trans('primersalto.tand5') }}</h1>
                                                    <p class="lead-hand">{{ trans('primersalto.tand6') }}</p>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-12">
                                            <div align="center" class="embed-responsive embed-responsive-16by9">
                                                <iframe width="100%" height="" src="https://www.youtube.com/embed/XbSILsmiVN4" frameborder="0" allowfullscreen></iframe>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <ul class="list-unstyled hand-list">
                                            <li class="wow fadeInLeft animation-delay-2 text-center" style="visibility: visible; animation-name: fadeInLeft;">
                                                <h1 class="handwriting no-margin">{{ trans('primersalto.tand1') }}</h1>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <hr class="dotted">
                            <p class="lead lead-sm text-justify">
                                {{ trans('primersalto.tand2') }}
                            </p>
                            <p class="lead lead-sm text-justify">
                                {{ trans('primersalto.tand3') }}
                            </p>
                            <p class="lead lead-sm text-justify">
                                {{ trans('primersalto.tand4') }}
                            </p>
                        </div>
                        <div class="text-center">
                        <span class="button-wrap">
                            <a href="{{ route('primersalto.precios') }}" class="button button-pill button-raised button-primary ">Ver Precios!</a>
                        </span>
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

@section('customscripts')

@endsection