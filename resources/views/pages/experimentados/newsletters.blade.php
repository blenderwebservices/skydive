@extends('layouts.main')
@section('meta-tags')
  <title>Boletines de Nuestros Partners | Skydive Cuautla</title>
  <meta name="description" content="Mantente actualizado con los boletines de seguridad de nuestros distintos partners.">
@stop
@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('divers.news') }}</h1>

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
                <h1 class="">{{ trans('divers.news') }}</h1>
                <div class="row">
                    <div class="col-md-12 ">
                        <table class="table-responsive table-hover" width="100%">
                            <thead>
                            <tr>
                                <th colspan="2">{{ trans('divers.newsdesc') }}</th>

                                <th>{{ trans('divers.newsdate') }}</th>
                                <th>{{ trans('divers.newslink') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>{{ trans('divers.n1') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_uspa.png') }}" alt="USPA Logo"></td>
                                <td>2014-2015</td>
                                <td><a href="{{ asset('http://sim.uspa.org/') }}" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>
                            <tr>
                                <td>{{ trans('divers.n2') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_vector.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="http://www.unitedparachutetechnologies.com/index.php/rig/category/all-product-service-bullentines" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>

                            <tr>
                                <td>{{ trans('divers.n3') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_sunpath.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="https://www.sunpath.com/servicebulletins.php" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>
                            <tr>
                                <td>{{ trans('divers.n4') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_mirage.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="https://www.miragesys.com/the-latest/" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>
                            <tr>
                                <td>{{ trans('divers.n5') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_velocity.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="http://www.velocityrigs.com/support/" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>

                            <tr>
                                <td>{{ trans('divers.n6') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_vector.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="http://skydivewings.com/rigging-and-bulletins/" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>
                            <tr>
                                <td>{{ trans('divers.n7') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_performancedesigns.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="http://performancedesigns.com/support.aspx" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>

                            <tr>
                                <td>{{ trans('divers.n8') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_aerodyne.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="http://www.flyaerodyne.com/support.asp" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>
                            <tr>
                                <td>{{ trans('divers.n9') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_cypres.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="http://www.cypres.cc/index.php?option=com_content&view=article&id=163&Itemid=115&lang=en" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>
                            <tr>
                                <td>{{ trans('divers.n10') }}</td>
                                <td><img src="{{ asset('img/newsletter/news_vigil.png') }}" alt="USPA Logo"></td>
                                <td>2015</td>
                                <td><a href="http://www.vigil.aero/service-bulletins" class="button btn-success"><i class="fa fa-external-link"></i> {{ trans('divers.seeonline') }}</a></td>
                            </tr>

                            </tbody>
                        </table>
                    </div>
                </div>

                <hr class="dotted">

                <section class="margin-bottom">

                </section>
            </div>

        </div>
    </div>

@endsection