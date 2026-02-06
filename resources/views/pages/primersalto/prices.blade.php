
@extends('layouts.main')

@section('meta-tags')
  <title>Salto En Paracaídas Precio | Skydive Cuautla</title>
  <meta name="description" content="Conoce todo lo que debes de saber sobre el salto en paracaídas. En Skydive Cuautla te asesoramos y te brindamos el mejor precio.">
@stop
@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('primersalto.precios') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.fjump') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-tandem-prices ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>

    <div class="container">
        <div class="row">

            @include('parts.primersalto.sidebar')

            <div class="col-md-9">

                <div class="tab-content margin-top">
                    <!-- PRICES BLOCK-->
                    <div class="row" >
                        <h1>{{ trans('primersalto.precios') }}</h1>
                        <h4>{{ trans('primersalto.text1') }}</h4>
                        <p class="lead lead-sm text-justify">
                            {{ trans('primersalto.text2') }}
                        </p>
                        <p class="lead lead-sm text-justify alert alert-danger">
                            {{ trans('primersalto.text3') }}
                        </p>
                        <p class="lead lead-sm text-justify">
                            {{ trans('primersalto.text4') }}
                        </p>
                        <hr class="dotted">
                        <h4>{{ trans('primersalto.qts1') }}</h4>
                        <p class="lead text-justify">
                        <ul>
                            <li>{{ trans('primersalto.qts2') }}</li>
                            <li>{{ trans('primersalto.qts3') }}</li>
                            <li>{{ trans('primersalto.qts4') }}</li>
                            <li>{{ trans('primersalto.qts6') }}</li>
                            <li>{{ trans('primersalto.qts7') }}</li>
                            <li>{{ trans('primersalto.qts8') }}</li>
                            <li>{{ trans('primersalto.qts9') }}</li>
                        </ul>
                        </p>
                        <hr class="dotted">
                        <p class="lead lead-sm text-justify alert alert-info">
                            {{ trans('primersalto.alert') }}<br>
                            <span class="text-center">
                                <a href="tel:+5215555178529">
                                    <phone>01-800<span style="color: #0099da;"> SKYDIVE</span></phone>
                                    / <phone>+52 (1) 55 5517<span style="color: #0099da;">.8529</span></phone>
                                </a>
                            </span>
                        </p>
                        <hr class="dotted">
                        <h4>{{ trans('primersalto.price_list') }}</h4>
                        <div class="table-responsive text-center">
                            <table class="table table-hover hidden-xs hidden-sm">
                                <thead>
                                <tr>
                                    <td class="info" rowspan="2">{{ trans('primersalto.height') }}</td>
                                    <td class="info" rowspan="2">{{ trans('primersalto.nores') }}</td>
                                    <td class="info" colspan="3">{{ trans('primersalto.res') }}</td>
                                </tr>
                                <tr>
                                    <td class="info">{{ trans('primersalto.monthur') }}</td>
                                    <td class="info" >{{ trans('primersalto.fri') }}</td>
                                    <td class="info" >{{ trans('primersalto.satsun') }}</td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>13.000 ft. snm</td>
                                    <td class="warning " style="vertical-align: middle;">$ 2,600 </td>
                                    <td colspan="3" class="success " style="vertical-align: middle;">$ 1,990</td>
                                </tr>
                                <tr>
                                    <td class="super-strong">
                                        17,000 ft. snm<br>
                                            <span class="label label-warning">
                                                <i class="fa fa-star-o"></i>
                                                PREMIUM</span><br>
                                            <span class="label label-success">
                                            {{ trans('primersalto.highest') }}
                                        </span>
                                    </td>
                                    <td class="warning " style="vertical-align: middle;">$ 3,200 </td>
                                    <td colspan="3" class="success " style="vertical-align: middle;"> $ 2,990 </td>
                                </tr>
                                </tbody>
                            </table>

                            <table class="table table-hover hidden-md hidden-lg">
                                <thead>
                                <tr>
                                    <td class="info" colspan="2">{{ trans('primersalto.jumps') }}</td>
                                </tr>
                                <tr>
                                    <td class="info" colspan="2">13,000 ft. snm</td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>{{ trans('primersalto.nores') }}</td>
                                    <td class="warning " style="vertical-align: middle;">$ 2,600 </td>
                                </tr>
                                <tr>
                                    <td>{{ trans('primersalto.monthur') }}</td>
                                    <td class="warning " style="vertical-align: middle;">
                                        $ 2,800
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ trans('primersalto.fri') }}</td>
                                    <td rowspan="2" class="success" style="vertical-align: middle;"> $ 1,990 </td>
                                </tr>

                                <tr>
                                    <td>{{ trans('primersalto.satsun') }}</td>
                                </tr>
                                <tr>
                                    <td class="super-strong info" colspan="2">
                                        17,000 ft. snm<br>
                                                <span class="label label-warning">
                                                    <i class="fa fa-star-o"></i>
                                                    PREMIUM</span><br>
                                                <span class="label label-success">
                                                {{ trans('primersalto.highest') }}
                                            </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ trans('primersalto.nores') }}</td>
                                    <td class="warning " style="vertical-align: middle;">$ 3,200 </td>
                                </tr>
                                <tr>
                                    <td>{{ trans('primersalto.monthur') }}</td>
                                    <td rowspan="3" class="success " style="vertical-align: middle;"> $ 2,990 </td>
                                </tr>
                                <tr>
                                    <td>{{ trans('primersalto.fri') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ trans('primersalto.satsun') }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <h4>{{ trans('primersalto.price_group') }}</h4>
                        <div class="table-responsive text-center">
                            <table class="table table-hover hidden-xs hidden-sm">
                                <thead>
                                <tr>
                                    <td class="info">{{ trans('primersalto.height') }}</td>
                                    <td class="info">{{ trans('primersalto.5to10') }}</td>
                                    <td class="info">{{ trans('primersalto.11more') }}</td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="super-strong">
                                        17,000 ft. snm<br>
                                            <span class="label label-warning">
                                                <i class="fa fa-star-o"></i>
                                                PREMIUM</span><br>
                                        <span class="label label-success">
                                            {{ trans('primersalto.highest') }}
                                        </span>
                                    </td>
                                    <td class="success ui-helper-center" style="vertical-align: middle;">
                                        $ 2,790  / {{ trans('primersalto.people') }}

                                    </td>
                                    <td  class="success ui-helper-center" style="vertical-align: middle;">
                                        {!! trans('primersalto.callus1') !!}
                                        <br>
                                        <span class="label label-success">
                                            {!! trans('primersalto.callus') !!}
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                            <table class="table table-hover hidden-lg hidden-md">
                                <tbody>
                                <tr>
                                    <td style="word-wrap:break-word;"  class="super-strong info" colspan="2">
                                        17,000 ft. snm<br>
                                            <span class="label label-warning">
                                                <i class="fa fa-star-o"></i>
                                                PREMIUM</span><br>
                                        <span class="label label-success">
                                            {{ trans('primersalto.highest') }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="word-wrap:break-word;" >{{ trans('primersalto.5to10') }}</td>
                                    <td style="word-wrap:break-word;"  class="success ui-helper-center" style="vertical-align: middle;">
                                        $ 2,790  / {{ trans('primersalto.people') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="word-wrap:break-word;" >11 o mas personas</td>
                                    <td style="word-wrap:break-word;"   class="success ui-helper-center" style="vertical-align: middle;">
                                        {!! trans('primersalto.callus1') !!}
                                        <br>
                                        <span class="label label-success">
                                            {!! trans('primersalto.callus') !!}
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">
                            <div
                                    class="fb-like"
                                    data-share="true"
                                    data-width="450"
                                    data-show-faces="true">
                            </div>
                        </div>

                        <div class="alert alert-success">
                            <p class="text-justify color-green">
                            <h4>{{ trans('primersalto.noticetitle') }}</h4>
                            <ul>
                                <li>{{ trans('primersalto.notice1') }}</li>
                                <li>{{ trans('primersalto.notice2') }}</li>
                            </ul>
                            </p>
                        </div>
                        <div class="alert alert-danger">
                            <p class="text-justify color-red">
                                <ul>
                                    <li>{{ trans('primersalto.war8') }}</li>
                                </ul>
                            </p>
                        </div>
                        <div class="alert alert-warning">
                            <p class="text-justify color-red">
                            <ul>
                                <li>{{ trans('primersalto.war0') }}</li>
                                <li>{{ trans('primersalto.war1') }}</li>
                                <li>{{ trans('primersalto.war2') }}</li>
                                <li>{{ trans('primersalto.war3') }}</li>
                                <li>{{ trans('primersalto.war4') }}</li>
                                <li>{{ trans('primersalto.war5') }}</li>
                            </ul>
                            </p>
                        </div>
                        <div class="text-center">
                            <span class="button-wrap">
                                    <a href="{{ route('online.step.one',[1]) }}" class="button button-pill button-raised button-primary ">{{ trans('titles.booknow') }}</a>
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