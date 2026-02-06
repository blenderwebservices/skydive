@extends('layouts.main')

@section('meta-tags')
  <title>Paracaidistas Experimentados: Precios por salto | Skydive Cuautla</title>
  <meta name="description" content="Tenemos las mejores precios para Solo Divers en México, ven salta en nuestra zona con alguno de nuestros Load Organizers">
@stop
@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('divers.prices') }}</h1>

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
                    <div class="col-lg-12" >
                        <h1>{{ trans('divers.prices') }}</h1>
                        <p class="lead lead-sm text-justify alert alert-info">
                            {{ trans('divers.intro') }}
                        </p>

                        <hr class="dotted">
                        <h3>{{ trans('divers.divers') }}</h3>
                        <div class="row">
                            <div class="col-lg-6 col-sm-6">
                                <div class="pricign-box animated fadeInUp animation-delay-9">
                                    <div class="pricing-box-header">
                                        <h2>13.000 ft.</h2>
                                    </div>
                                    <div class="pricing-box-price">
                                        <h3>$ 480 <sub>/ {{ trans('divers.per_jump') }}</sub> </h3>
                                    </div>
                                    <div class="pricing-box-footer">
                                        {{ trans('divers.req_license') }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-sm-6">
                                <div class="pricign-box animated fadeInUp animation-delay-9">
                                    <div class="pricing-box-header">
                                        <h2>Hop n' Pop</h2>
                                        <p>5.000 ft</p>
                                    </div>
                                    <div class="pricing-box-price">
                                        <h3>$ 300 <sub>/ {{ trans('divers.per_jump') }}</sub> </h3>
                                    </div>
                                    <div class="pricing-box-footer">
                                        {{ trans('divers.req_license') }}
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