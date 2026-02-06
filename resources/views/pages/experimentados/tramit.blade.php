@extends('layouts.main')

@section('meta-tags')
  <title>Licencia de Paracaidismo: ¿Cúales son los requisitos? | Skydive Cuautla</title>
  <meta name="description" content="Existen una serie de requisitos antes de obtener tu licencia, como socios de la USPA, podemos asesorarte en la solicitud de tu licencia internacional.">
@stop

@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('divers.tramit') }}</h1>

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
                    <div class="col-md-12" >
                        <h1>{{ trans('divers.how_title') }}</h1>
                        <hr class="dotted">

                        <div class="panel panel-primary">
                            <div class="panel-body">
                                <p class="lead lead-sm text-justify">
                                    {{ trans('divers.how1') }}<br>
                                    {{ trans('divers.how2') }}
                                </p>
                                <ul>
                                    <li>{{ trans('divers.tabletitle1') }}</li>
                                    <li>{{ trans('divers.tabletitle2') }}</li>
                                    <li>{{ trans('divers.tabletitle3') }}</li>
                                    <li>{{ trans('divers.tabletitle4') }}</li>
                                </ul>
                            </div>
                        </div>

                        <div class="text-justify">
                            <table class="table table-bordered hidden-md hidden-lg">
                                <thead>
                                <tr>
                                    <td style="word-wrap:break-word;" class="text-center">{{ trans('divers.reque') }}</td>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- LICENCIA A -->
                                <tr>
                                    <td style="word-wrap:break-word;" class="text-center success">{{ trans('divers.la') }}</td>
                                </tr>
                                <tr>
                                    <td style="word-wrap:break-word;" class="success">
                                        <ul>
                                            <li>{{ trans('divers.la1') }}</li>
                                            <li>{{ trans('divers.la2') }}</li>
                                            <li>{{ trans('divers.la3') }}</li>
                                        </ul>
                                    </td>
                                </tr>
                                <!-- LICENCIA B -->
                                <tr>
                                    <th class="info text-center">{{ trans('divers.lb') }}</th>
                                </tr>
                                <tr>
                                    <td style="word-wrap:break-word;" class="info">
                                        <ul>
                                            <li>{{ trans('divers.lb1') }}</li>
                                            <li>{{ trans('divers.lb2') }}</li>
                                            <li>{{ trans('divers.lb3') }}</li>
                                            <li>{{ trans('divers.lb4') }}</li>
                                            <li>{{ trans('divers.lb5') }}</li>
                                            <li>{{ trans('divers.lb6') }}</li>
                                            <li>{{ trans('divers.lb7') }}</li>
                                            <li>{{ trans('divers.lb8') }}</li>
                                        </ul>
                                    </td>
                                </tr>

                                <!-- LICENCIA C -->
                                <tr>
                                    <th class="text-center warning">{{ trans('divers.lc') }}</th>
                                </tr>
                                <tr>
                                    <td style="word-wrap:break-word;" class="warning">
                                        <ul>
                                            <li>{{ trans('divers.lc1') }}</li>
                                            <li>{{ trans('divers.lc2') }}</li>
                                            <li>{{ trans('divers.lc3') }}</li>
                                            <li>{{ trans('divers.lc4') }}</li>
                                            <li>{{ trans('divers.lc5') }}</li>
                                        </ul>
                                    </td>
                                </tr>
                                <!-- LICENCIA D -->
                                <tr>
                                    <th class="text-center danger">{{ trans('divers.ld') }}</th>
                                </tr>
                                <tr>
                                    <td style="word-wrap:break-word;" class="danger">
                                        <ul>
                                            <li>{{ trans('divers.ld1') }}</li>
                                            <li>{{ trans('divers.ld2') }}</li>
                                            <li>{{ trans('divers.ld3') }}</li>
                                            <li>{{ trans('divers.ld4') }}</li>
                                        </ul>
                                    </td>
                                </tr>

                                </tbody>
                            </table>


                            <table class="table table-bordered table-hover hidden-sm hidden-xs">
                                <thead>
                                <tr>
                                    <td style="word-wrap:break-word;" colspan="2" class="text-center">{{ trans('divers.reque') }}</td>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- LICENCIA A -->
                                <tr>
                                    <th class="text-center success">{{ trans('divers.la') }}</th>
                                    <td style="word-wrap:break-word;" class="success">
                                        <ul>
                                            <li>{{ trans('divers.la1') }}</li>
                                            <li>{{ trans('divers.la2') }}</li>
                                            <li>{{ trans('divers.la3') }}</li>
                                        </ul>
                                    </td>
                                </tr>
                                <!-- LICENCIA B -->
                                <tr>
                                    <th class="info text-center">{{ trans('divers.lb') }}</th>
                                    <td style="word-wrap:break-word;" class="info">
                                        <ul>
                                            <li>{{ trans('divers.lb1') }}</li>
                                            <li>{{ trans('divers.lb2') }}</li>
                                            <li>{{ trans('divers.lb3') }}</li>
                                            <li>{{ trans('divers.lb4') }}</li>
                                            <li>{{ trans('divers.lb5') }}</li>
                                            <li>{{ trans('divers.lb6') }}</li>
                                            <li>{{ trans('divers.lb7') }}</li>
                                            <li>{{ trans('divers.lb8') }}</li>
                                        </ul>
                                    </td>
                                </tr>
                                <!-- LICENCIA C -->
                                <tr>
                                    <th class="text-center warning">{{ trans('divers.lc') }}</th>
                                    <td style="word-wrap:break-word;" class="warning">
                                        <ul>
                                            <li>{{ trans('divers.lc1') }}</li>
                                            <li>{{ trans('divers.lc2') }}</li>
                                            <li>{{ trans('divers.lc3') }}</li>
                                            <li>{{ trans('divers.lc4') }}</li>
                                            <li>{{ trans('divers.lc5') }}</li>
                                        </ul>
                                    </td>
                                </tr>
                                <!-- LICENCIA D -->
                                <tr>
                                    <th class="text-center danger">{{ trans('divers.ld') }}</th>
                                    <td style="word-wrap:break-word;" class="danger">
                                        <ul>
                                            <li>{{ trans('divers.ld1') }}</li>
                                            <li>{{ trans('divers.ld2') }}</li>
                                            <li>{{ trans('divers.ld3') }}</li>
                                            <li>{{ trans('divers.ld4') }}</li>
                                        </ul>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <hr class="dotted">
                        <div class="row">
                            <div class="col-lg-12 text-center">
                                <h4 >{{ trans('divers.uspa') }}</h4>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12">
                                <a href="http://www.uspa.org/Safety-Training/Licenses"
                                   class="center-block"> <img src="{{ asset('img/partners/uspa2.png') }}"
                                                              alt="USPA" class="img-responsive center-block"></a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection