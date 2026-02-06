@extends('layouts.main')

@section('meta-tags')
  <title>Curso de Paracaidismo: Aprende a Saltar en Paracaídas | Skydive Cuautla</title>
  <meta name="description" content="El curso de paracaidismo que tenemos junto con Skydive University tiene varios niveles y está aprobado a nivel mundial ¡Aprende a saltar en paracaídas solo!">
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

                    <!-- SECTION COURSES HOME -->

                    <h1>{{ trans('titles.skuni') }}</h1>
                    <hr class="dotted">

                    <p class="lead lead-sm dropcaps text-justify">
                        {{ trans('skyuni.cert1') }}
                    </p>
                    <p class="lead lead-sm text-justify">
                        {{ trans('skyuni.cert2') }}
                    </p>
                    <p class="lead lead-sm text-justify">
                        {{ trans('skyuni.cert3') }}
                    </p>

                    <p class="text-center lead text-danger">
                        {{ trans('skyuni.cert4') }}
                    </p>
                    <hr class="dotted">
                    <h3>{{ trans('skyuni.teo') }}</h3>
                    <p class="lead lead-sm  dropcaps text-justify">
                        {{ trans('skyuni.teo1') }}
                    </p>

                    <hr class="dotted">
                    <h3>{{ trans('skyuni.niv1') }}</h3>
                    <p class="lead lead-sm  dropcaps text-justify">
                        {{ trans('skyuni.niv2') }}
                    </p>
                    <p class="lead lead-sm text-justify">
                        {{ trans('skyuni.niv3') }}
                    </p>
                    <p class="lead lead-sm text-justify">
                        {{ trans('skyuni.niv4') }}
                    </p>


                </div>
            </div>

        </div>
    </div>

@endsection