@extends('layouts.main')

@section('meta-tags')
  <title>Salto en Paracaídas VIP | Skydive Cuautla</title>
  <meta name="description" content="¡Vive la experiencia de un salto en paracaídas VIP y relájate mientras nosotros nos encargamos de todo para que tu solo te dediques a disfrutar de tu salto!">
@stop
@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('primersalto.vip') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="{{ route('home') }}">{{ trans('titles.home') }}</a></li>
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
                        <h1>{{ trans('primersalto.vip') }}</h1>
                        <div class="">
                            <p class="lead lead-sm dropcaps text-justify">
                                {{ trans('primersalto.vip_sub') }}
                            </p>
                            <p>
                                {{ trans('primersalto.vip1') }}
                            </p>
                            <hr class="dotted">
                            <div class="tab-content">
                                <div class="tab-pane active" id="mac">
                                    <div class="row">
                                        <div class="col-md-6 col-md-offset-3">
                                            <ul class="list-unstyled hand-list">
                                                <li class="wow fadeInLeft animation-delay-2" style="visibility: visible; animation-name: fadeInLeft;">
                                                    <h1 class="handwriting no-margin">{{ trans('primersalto.vip1_Sub') }}</h1>
                                                    <p style="font-size: 2em; color: forestgreen; margin-bottom: 0px;" class="lead-hand text-center">31 {{ trans('titles.jul') }} - Cuautla</p>
                                                    <p style="font-size: 2em; color: forestgreen; margin-bottom: 0px;" class="lead-hand text-center">28 {{ trans('titles.aug') }} - Puebla</p>
                                                    <p style="font-size: 2em; color: forestgreen; margin-bottom: 0px;" class="lead-hand text-center">25 {{ trans('titles.sep') }} - Cuautla</p>
                                                    <p style="font-size: 2em; color: forestgreen; margin-bottom: 0px;" class="lead-hand text-center">30 {{ trans('titles.oct') }} - Puebla</p>
                                                    <p style="font-size: 2em; color: forestgreen; margin-bottom: 0px;" class="lead-hand text-center">27 {{ trans('titles.nov') }} - Cuautla</p>
                                                </li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <h3>{{ trans('primersalto.vip_details') }}</h3>
                                <table class="table table-responsive">
                                    <tbody>
                                        <tr>
                                            <th>{{ trans('primersalto.vip_det1') }}</th>
                                            <td>{{ trans('primersalto.vip_det1_cont') }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ trans('primersalto.vip_det2') }}</th>
                                            <td>{{ trans('primersalto.vip_det2_cont') }}
                                                <a href="https://goo.gl/maps/onHXWsumZgw">
                                                    {{ trans('primersalto.vip_det2_how') }}</a> </td>
                                        </tr>
                                        <tr>
                                            <th>{{ trans('primersalto.vip_det4') }}</th>
                                            <td>{{ trans('primersalto.vip_det4_cont') }}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            <hr class="dotted" />
                            <h3>{{ trans('primersalto.vip3') }}</h3>
                            <div class="alert-info">
                                <ul>
                                    <li><p class="lead text-justify"> {{ trans('primersalto.vip4') }} </p></li>
                                    <li><p class="lead text-justify"> {{ trans('primersalto.vip5') }} </p></li>
                                    <li><p class="lead text-justify"> {{ trans('primersalto.vip6') }} </p></li>
                                    <li><p class="lead text-justify"> {{ trans('primersalto.vip7') }} </p></li>
                                    <li><p class="lead text-justify"> {{ trans('primersalto.vip8') }} </p></li>
                                    <li><p class="lead text-justify"> {{ trans('primersalto.vip9') }} </p></li>
                                    <li><p class="lead text-justify"> {{ trans('primersalto.vip10') }} </p></li>
                                    <li><p class="lead text-justify"> {{ trans('primersalto.vip11') }} </p></li>
                                </ul>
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