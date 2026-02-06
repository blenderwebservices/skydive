@extends('layouts.main')

@section('meta-tags')
  <title>Instalaciones y Zona de Paracaidismo | Skydive Cuautla</title>
  <meta name="description" content="Skydive Cuautla es la mejor zona para vivir la experiencia del salto en paracaídas. No esperes más y aprovecha nuestras promociones ¡Vive el skydiving!">
@stop
@section('content')

    <header class="main-header" style="margin-bottom: 0px;">
        <div class="container">
            <h1 class="page-title">{{ trans('facilities.dropzone') }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.facilities') }}</li>
            </ol>
        </div>
    </header>
    <header class="top-image-dropzone ar-intro-product" style="margin-bottom: 20px;">
        <div class="container text-center">
        </div>
    </header>

    <div class="container">
        <div class="row">
            <!-- SIDEBAR -->
            @include('parts.instalaciones.sidebar')

                    <!-- CONTENT -->
            <div class="col-md-9">

                <div class="row margin-top">
                    <!-- LICENSE BLOCK -->
                    <div class="col-lg-12">
                        <h1>{{ trans('facilities.dz1') }}</h1>
                        <div class="panel panel-border">
                            <div class="panel-body lead lead-sm text-justify ">
                                {{ trans('facilities.dz2') }}
                                <address>{{ trans('facilities.dz3') }}</address>
                            </div>
                            <a class="button button-primary-flat button-block" href="https://www.google.com.mx/maps/place/Skydive+Cuautla/@18.7062753,-98.8943845,110904m/data=!3m1!1e3!4m5!1m2!2m1!1sskydive+cuautla!3m1!1s0x85ce66c454310a15:0xf47ad91badb2b47c!6m1!1e1?hl=es-419">Ver Instrucciones en Navegador</a>
                        </div>
                    </div>
                </div>

                <div class="row margin-bottom">
                    <!-------->
                    <div class="col-xs-6 col-md-4 img-responsive">
                        <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg1">
                            <img src="{{ asset('img/cuautla/dropzone/thumbnail_dropzone_1.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive" >
                        </a>
                    </div>

                    <div class="modal fade" id="modalimg1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <p>
                                        <img src="{{ asset('img/cuautla/dropzone/dropzone_1.jpg') }}" alt="Skydive Puebla Instalations" class="img-responsive imageborder aligncenter" >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-------->
                    <div class="col-xs-6 col-md-4">
                        <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg2">
                            <img src="{{ asset('img/cuautla/dropzone/thumbnail_dropzone_2.jpg') }}" alt="">
                        </a>
                    </div>

                    <div class="modal fade" id="modalimg2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <p>
                                        <img src="{{ asset('img/cuautla/dropzone/dropzone_2.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-------->
                    <div class="col-xs-6 col-md-4">
                        <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg3">
                            <img src="{{ asset('img/cuautla/dropzone/thumbnail_dropzone_3.jpg') }}" alt="">
                        </a>
                    </div>

                    <div class="modal fade" id="modalimg3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <p>
                                        <img src="{{ asset('img/cuautla/dropzone/dropzone_3.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-------->
                    <div class="col-xs-6 col-md-4">
                        <a href="#" class="thumbnail" data-toggle="modal" data-target="#modalimg4">
                            <img src="{{ asset('img/cuautla/dropzone/thumbnail_dropzone_4.jpg') }}" alt="">
                        </a>
                    </div>

                    <div class="modal fade" id="modalimg4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <p>
                                        <img src="{{ asset('img/cuautla/dropzone/dropzone_4.jpg') }}" alt="" class="img-responsive imageborder aligncenter" >
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection