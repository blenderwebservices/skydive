@extends('layouts.main')

@section('meta-tags')
  <title>Promociones de Paracaidismo | Skydive Cuautla</title>
  <meta name="description" content="Las mejores promociones de paracaidismo las encontrarás en Skydive Cuautla. Descubre todo lo que ofrecemos y no te pierdas la experiencia del paracaidismo.">
@stop

@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('primersalto.promos') }}</h1>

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
                        <h1>{{ trans('primersalto.promos') }}</h1>
                        <div class="table-responsive text-center">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <td class="info">{{ trans('primersalto.promos') }}</td>
                                    <td class="info">{{ trans('primersalto.days') }}</td>
                                    <td class="info">{{ trans('primersalto.promo_desc') }}</td>
                                    <td class="info">{{ trans('primersalto.promo_price') }}</td>
                                </tr>
                                </thead>
                                <tbody>

                                <tr>
                                    <th>{{ trans('primersalto.promo3_title') }}</th>
                                    <td class="warning">{{ trans('primersalto.promo3_days') }}</td>
                                    <td class="">
                                        {{ trans('primersalto.promo3_des1') }}<br>
                                        {{ trans('primersalto.promo3_des2') }}
                                    </td>
                                    <td class="success"> - </td>
                                </tr>
                                <tr>
                                    <th>{{ trans('primersalto.promo4_title') }}</th>
                                    <td  class="warning">{{ trans('primersalto.promo4_days') }}</td>
                                    <td class="">
                                        {{ trans('primersalto.promo_17ft') }}<br>
                                        {{ trans('primersalto.promo4_des1') }}
                                    </td>
                                    <td class="success"> - </td>
                                </tr>
                                <tr>
                                    <th>{{ trans('primersalto.vip_title') }}</th>
                                    <td class="warning">
                                        <a href="{{ route('primersalto.vip') }}">{{ trans('primersalto.vip_sche') }}</a>
                                    </td>
                                    <td class="">
                                        {{ trans('primersalto.promo_17ft') }}<br>
                                        {{ trans('primersalto.vip_des1') }}
                                    </td>
                                    <td class="success"> - </td>
                                </tr>
                                <tr>
                                    <th>{{ trans('primersalto.aff_woman_title') }}</th>
                                    <td class="warning">{{ trans('primersalto.aff_woman_sche') }}</td>
                                    <td class="">
                                        {{ trans('primersalto.promo_17ft') }}<br>
                                        {{ trans('primersalto.aff_woman_des') }}
                                    </td>
                                    <td class="success"> - </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-warning">
                            <p class="text-justify color-red">
                                <ul>
                                    <li>{{ trans('primersalto.war6') }}</li>
                                    <li>{{ trans('primersalto.war7') }}</li>
                                    <li>{{ trans('primersalto.war1') }}</li>
                                    <li>{{ trans('primersalto.war2') }}</li>
                                    <li>{{ trans('primersalto.war3') }}</li>
                                    <li>{{ trans('primersalto.war4') }}</li>
                                </ul>
                            </p>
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