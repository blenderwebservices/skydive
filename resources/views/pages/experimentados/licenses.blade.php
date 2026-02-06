@extends('layouts.main')

@section('meta-tags')
  <title>Obtén Tu Licencia De Paracaidista Experimentado | Skydive Cuautla</title>
  <meta name="description" content="Si quieres obtener una licencia para saltar en paracaídas acude con nosotros. Skydive Cuautla cumple con todos los estándares y es válida a nivel mundial.">
@stop
@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('divers.license') }}</h1>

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

                <div class="row margin-top">

                    <!-- LICENSE BLOCK -->
                    <div class="col-lg-12">
                        <h1></h1>
                        <div class="panel panel-border">
                            <div class="panel-body lead lead-sm text-justify ">
                                <ul>
                                    <li>{{ trans('divers.des1') }}</li>
                                    <li>{{ trans('divers.des2') }}</li>
                                    <li>{{ trans('divers.des3') }}</li>
                                    <li>{{ trans('divers.des4') }}</li>
                                    <li>{{ trans('divers.des5') }}</li>
                                    <li>{{ trans('divers.des6') }}</li>
                                    <li>{{ trans('divers.des7') }}</li>
                                </ul>
                            </div>
                        </div>

                        <p class="text-center small" style="color: #ae0000;">
                            {{ trans('divers.des8') }}
                        </p>
                        <hr class="dotted">
                        <h3>{{ trans('divers.req') }}</h3>
                        <div class="table-responsive text-center">
                            <table class="table table-hover table-bordered">
                                <thead>
                                <tr>
                                    <td class="">{{ trans('divers.typ') }}</td>
                                    <td class="">{{ trans('divers.req') }}</td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <th class="success">{{ trans('divers.licA') }}</th>
                                    <td class="warning">
                                        {{ trans('divers.licA1') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="success">{{ trans('divers.LicB') }}</th>
                                    <td class="warning">
                                        {{ trans('divers.LicB1') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="success">{{ trans('divers.LicCD') }}</th>
                                    <td class="warning">
                                        {{ trans('divers.LicCD1') }}
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <p class="small text-center" style="color: #ae0000;">
                            {{ trans('divers.warn') }}
                        </p>

                    </div>
                </div>


                <hr class="dotted">
                <section class="margin-bottom">
                </section>
            </div>

        </div>
    </div>

@endsection