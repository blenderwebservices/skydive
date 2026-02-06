@extends('layouts.main')

@section('meta-tags')
  <title>Tu Primer Salto En Paracaídas: Foto y Video | Skydive Cuautla</title>
  <meta name="description" content="Tu primer salto en paracaídas merece el mejor recuerdo. En Skydive Cuautla contamos con camarógrafos y paracaidistas profesionales para que te acompañen.">
@stop

@section('content')
    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('primersalto.multi') }}</h1>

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

                    <!-- PHOTO AND VIDEOS BLOCK -->
                    <div class="row text-justify" id="photovideo">
                        <h1>{{ trans('primersalto.photo_video') }}</h1>
                        <p class="lead lead-sm">
                            {{ trans('primersalto.pv1') }}
                        </p>
                        <p class="lead lead-sm">
                            {{ trans('primersalto.pv2') }}
                        </p>

                        <div class="table-responsive text-center">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <td> </td>
                                    <td class="">{{ trans('primersalto.pv_des') }}</td>
                                    <td class="">{{ trans('primersalto.pv_price') }}</td>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="info">{{ trans('primersalto.photo_video') }}</td>
                                    <td class="info">{{ trans('primersalto.pv_text1') }}</td>
                                    <td class="info">$ 1.400</td>
                                </tr>
                                <tr>
                                    <td class="info">{{ trans('primersalto.pv_pck2') }}</td>
                                    <td class="info">{{ trans('primersalto.pv_text2') }}</td>
                                    <td class="info">$ 1000</td>
                                </tr>
                                <tr>
                                    <td class="warning"> <span class="label label-warning"> {{ trans('primersalto.pv_pck3') }}</span></td>
                                    <td class="warning">{{ trans('primersalto.pv_text3') }}</td>
                                    <td class="warning">$ 1900</td>
                                </tr>

                                </tbody>
                            </table>
                        </div>

                        <div class="row">
                            <div class="col-xs-6 col-md-4">
                                <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg1">
                                    <img src="{{ asset('img/puebla/cups/cups_1.jpg') }}" alt="" >
                                </a>
                            </div>

                            <div class="modal fade" id="modalimg1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <p>
                                                <img src="{{ asset('img/puebla/cups/cups_1.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xs-6 col-md-4">
                                <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg2">
                                    <img src="{{ asset('img/puebla/freefall/freefall_1.jpg') }}" alt="">
                                </a>
                            </div>

                            <div class="modal fade" id="modalimg2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <p>
                                                <img src="{{ asset('img/puebla/freefall/freefall_1.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xs-6 col-md-4">
                                <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg3">
                                    <img src="{{ asset('img/puebla/groundandplane/plane_1.jpg') }}" alt="">
                                </a>
                            </div>

                            <div class="modal fade" id="modalimg3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <p>
                                                <img src="{{ asset('img/puebla/groundandplane/plane_1.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xs-6 col-md-4">
                                <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg4">
                                    <img src="{{ asset('img/puebla/preparations/prep_1.jpg') }}" alt="">
                                </a>
                            </div>

                            <div class="modal fade" id="modalimg4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <p>
                                                <img src="{{ asset('img/puebla/preparations/prep_1.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xs-6 col-md-4">
                                <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg5">
                                    <img src="{{ asset('img/puebla/takeoff/takeoff_1.jpg') }}" alt="">
                                </a>
                            </div>

                            <div class="modal fade" id="modalimg5" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <p>
                                                <img src="{{ asset('img/puebla/takeoff/takeoff_1.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xs-6 col-md-4">
                                <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg6">
                                    <img src="{{ asset('img/puebla/freefall/freefall_2.JPG') }}" alt="">
                                </a>
                            </div>

                            <div class="modal fade" id="modalim6" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <p>
                                                <img src="{{ asset('img/puebla/freefall/freefall_2.JPG') }}" alt="" class="img-responsive imageborder aligncenter" >
                                            </p>
                                        </div>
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