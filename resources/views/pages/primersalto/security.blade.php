@extends('layouts.main')

@section('meta-tags')
  <title>Salto en Paracaídas Seguro | Skydive Cuautla</title>
  <meta name="description" content="En Skydive Cuautla cuenta con todo  realizar un salto en paracaídas seguro, los aviones,  instructores, los equipos y la zona de aterrizaje.Todos certificados">
@stop
@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('primersalto.seguridad') }}</h1>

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
                    <!-- OFFERS BLOCKS -->
                    <div class="row" >
                        <h1>{{ trans('primersalto.seguridad') }}</h1>
                        <div class="col-lg-12">
                            <p class="text-justify lead dropcaps">
                                {{ trans('primersalto.sec_text') }}
                            </p>

                        </div>
                        <div class="col-lg-12">
                            <p class="alert alert-warning lead-sm text-center">
                                {{ trans('primersalto.sec_text2') }}
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-lg-4">
                            <img height="200px" src="{{ asset('img/certifications/uspa_logo_medium.png') }}" class="img-responsive">
                        </div>
                        <div class="col-sm-12 col-lg-4">
                            <img height="200px" src="{{ asset('img/certifications/faa_logo.png') }}" class="img-responsive">
                        </div>
                        <div class="col-sm-12 col-lg-4">
                            <img height="200px" src="{{ asset('img/certifications/dgac_logo.jpg') }}" class="img-responsive">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection