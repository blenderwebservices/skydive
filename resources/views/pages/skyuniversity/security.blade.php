@extends('layouts.main')

@section('meta-tags')
  <title>Curso de Paracaidismo: Sobre la Seguridad | Skydive Cuautla</title>
  <meta name="description" content="Al tomar tu curso de paracaidismo, tienes que tener en cuenta las medidas de seguridad, y aprender solo de los mejores ¿qué esperas?">
@stop

@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('skyuni.certifications') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.skuni') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-skyu ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- SIDEBAR -->
            @include('parts.skyuniversity.sidebar')

                    <!-- PAGE CONTENT-->

            <div class="col-md-9">
                <div class="row">

                    <!-- SECTION SECURITY -->
                    <h1>{{ trans('skyuni.security') }}</h1>
                    <hr class="dotted">

                    <p class="lead lead-sm dropcaps text-justify">
                        {{ trans('skyuni.sec1') }}
                    </p>
                    <p class="lead lead-sm text-justify">
                        {{ trans('skyuni.sec2') }}
                    </p>
                    <p class="lead lead-sm text-justify">
                        {{ trans('skyuni.sec3') }}
                    </p>
                    <p class="lead lead-sm text-justify">
                        {{ trans('skyuni.sec4') }}
                    </p>

                    <div class="image-responsive text-center">
                        <div class="col-lg-4 col-sm-12 text-center">
                            <img src=" {{ asset('img/certifications/fai_logo_small.png') }}" class="img-responsive" >
                        </div>
                        <div class="col-lg-4 col-sm-12 text-center" >
                            <img src="{{ asset('img/certifications/skydiveuniversity_logo_small.png') }}" class="img-responsive" >
                        </div>
                        <div class="col-lg-4 col-sm-12 text-center">
                            <img src="{{ asset('img/certifications/uspa_logo_small.png') }}" class="img-responsive" >
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection