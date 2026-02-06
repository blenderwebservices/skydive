@extends('layouts.main')

@section('title', 'Principal')

@section('content')

<section class="carousel-section">
    <div id="carousel-example-generic" class="carousel carousel-razon slide" data-ride="carousel" data-interval="8000">
        <!-- Indicators -->
        <ol class="carousel-indicators">
            <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
            <li data-target="#carousel-example-generic" data-slide-to="1"></li>
            <li data-target="#carousel-example-generic" data-slide-to="2"></li>
        </ol>

        <!-- Wrapper for slides -->
        <div class="carousel-inner">
            <div class="item active">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-sm-7">
                            <div class="carousel-caption">
                                <div class="carousel-text">
                                    <h1 class="animated fadeInDownBig animation-delay-7 carousel-title">{{ trans('pagetext.slide1_title') }}</h1>
                                    <h2 class="animated fadeInDownBig animation-delay-5  crousel-subtitle">{{ trans('pagetext.slide1_subtitle') }}</h2>
                                    <ul class="list-unstyled carousel-list">
                                        <li class="animated bounceInLeft animation-delay-11"><i class="fa fa-check"></i>{{ trans('pagetext.slide1_text1') }}</li>
                                        <li class="animated bounceInLeft animation-delay-13"><i class="fa fa-check"></i>{{ trans('pagetext.slide1_text2') }}</li>
                                        <li class="animated bounceInLeft animation-delay-15"><i class="fa fa-check"></i>{{ trans('pagetext.slide1_text3') }}</li>

                                    </ul>
                                    <p class="animated fadeInUpBig animation-delay-17">{{ trans('pagetext.slide1_text_footer') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-5 hidden-xs carousel-img-wrap">
                            <div class="carousel-img">
                                <!--<img src="img/cuautla/jump/firstjump_tandem1.png" class="img-responsive animated bounceInUp animation-delay-3" alt="Image" height="300px">-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-sm-8">
                            <div class="carousel-caption">
                                <div classs="carousel-text">
                                    <h1 class="animated fadeInDownBig animation-delay-7 carousel-title">{{ trans('pagetext.slide2_title') }}</h1>
                                    <h2 class="animated fadeInDownBig animation-delay-5  crousel-subtitle">{{ trans('pagetext.slide2_subtitle') }}</h2>
                                    <ul class="list-unstyled carousel-list">
                                        <li class="animated bounceInLeft animation-delay-11"><i class="fa fa-check"></i>{{ trans('pagetext.slide2_text1') }}</li>
                                        <li class="animated bounceInLeft animation-delay-13"><i class="fa fa-check"></i>{{ trans('pagetext.slide2_text2') }}</li>
                                        <li class="animated bounceInLeft animation-delay-15"><i class="fa fa-check"></i>{{ trans('pagetext.slide2_text3') }}</li>
                                    </ul>
                                    <p class="animated fadeInUpBig animation-delay-17">{{ trans('pagetext.slide2_text_footer') }}.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-4 hidden-xs carousel-img-wrap">
                            <div class="carousel-img">
                                <!--<img src="img/cuautla/cups/cups_1.jpg" class="img-responsive animated bounceInUp animation-delay-3" alt="Image" style="height: 300px; width: 500px;">-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 col-md-7 col-sm-9">
                            <div class="carousel-caption">
                                <div class="carousel-text">
                                    <h1 class="animated fadeInDownBig animation-delay-7 carousel-title">{{ trans('pagetext.slide3_title') }}</h1>
                                    <h2 class="animated fadeInDownBig animation-delay-5  crousel-subtitle">{{ trans('pagetext.slide3_subtitle') }}</h2>
                                    <ul class="list-unstyled carousel-list">
                                        <li class="animated bounceInLeft animation-delay-11"><i class="fa fa-check"></i>{{ trans('pagetext.slide3_text1') }}</li>
                                        <li class="animated bounceInLeft animation-delay-13"><i class="fa fa-check"></i>{{ trans('pagetext.slide3_text2') }}</li>
                                        <li class="animated bounceInLeft animation-delay-15"><i class="fa fa-check"></i>{{ trans('pagetext.slide3_text3') }}</li>
                                    </ul>
                                    <p class="animated fadeInUpBig animation-delay-17">{{ trans('pagetext.slide3_text_footer') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-5 col-sm-3 hidden-xs carousel-img-wrap">
                            <div class="carousel-img">
                                <!--<img src="img/demo/pre3.png" class="img-responsive animated bounceInUp animation-delay-3" alt="Image">-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- -->

        <!-- Controls -->
        <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
            <span class="glyphicon glyphicon-chevron-left"></span>
        </a>
        <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
            <span class="glyphicon glyphicon-chevron-right"></span>
        </a>
    </div>
</section> <!-- carousel -->

<!--<section class="section-lines">-->
<div class="container">
    <div class="row">
        <div class="col-md-12">

            <div class="panel panel-border">
                <div class="panel-body">
                    <h2 style="text-align: center"> {{ trans('pagetext.rep_title') }}</h2>
                    <ul>
                        <li> {{ trans('pagetext.rep_1') }} </li>
                        <li> {{ trans('pagetext.rep_2') }} </li>
                        <li> {{ trans('pagetext.rep_3') }} </li>
                        <li> {{ trans('pagetext.rep_4') }} </li>
                        <li> {{ trans('pagetext.rep_5') }} </li>
                        <li> {{ trans('pagetext.rep_6') }} </li>
                        <li> {{ trans('pagetext.rep_7') }} </li>
                        <li> {{ trans('pagetext.rep_8') }} </li>
                    </ul>
                    <div class="text-center">
                        <span class="button-wrap">
                            <a href="{{ route('primersalto.tandem') }}" class="button button-pill button-raised button-primary ">{{ trans('pagetext.rep_btn') }}</a>
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- </section> -->


<div class="container">

    <p class="slogan text-center">
        {{ trans('pagetext.mission') }}
    </p>

    <section class="margin-bottom">
        <h2 class="section-title">{{ trans('titles.services') }}</h2>
        <div class="bxslider-controls">
            <span id="bx-prev4"></span>
            <span id="bx-next4"></span>
        </div>
        <ul class="bxslider" id="latest-works">
            <li>
                <div class="img-caption-ar">
                    <img src="{{ asset('img/cuautla/freefall/img_4.jpg') }}" class="img-responsive" alt="Salto Tandem" height="100%" width="100%">
                    <div class="caption-ar">
                        <div class="caption-content">
                            <a href="{{ route('primersalto.tandem') }}" class="animated fadeInDown">{{ trans('titles.promo_tandem') }}</a>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                <div class="img-caption-ar">
                    <img src="{{ asset('img/puerto/puerto_2.jpg') }}" class="img-responsive" alt="Salto en Paracaidas" height="100%" width="100%">
                    <div class="caption-ar">
                        <div class="caption-content">
                            <a href="{{ route('experimentados')  }}" class="animated fadeInDown">{{ trans('titles.promo_divers') }}</a>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                <div class="img-caption-ar">
                    <img src="{{ asset('img/cuautla/takeoff/takeoff_7.jpg') }}" class="img-responsive" alt="El Avion de SkydiveCuautla" height="100%" width="100%">
                    <div class="caption-ar">
                        <div class="caption-content">
                            <a href="{{ route('instalaciones') }}" class="animated fadeInDown">{{ trans('titles.promo_dz') }}</a>

                        </div>
                    </div>
                </div>
            </li>
            <li>
                <div class="img-caption-ar">
                    <img src="{{ asset('img/boogie/boogie_promo_big.jpg') }}" class="img-responsive" alt="Boogie 2015" height="100%" width="100%">
                    <div class="caption-ar">
                        <div class="caption-content">
                            <a href="{{ route('boogies.main') }}" class="animated fadeInDown">{{ trans('titles.promo_boogie') }}</a>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                <div class="img-caption-ar">
                    <img src="{{ asset('img/aff/banner_aff_small.jpg') }}" class="img-responsive" alt="Curso AFF" height="100%" width="100%">
                    <div class="caption-ar">
                        <div class="caption-content">
                            <a href="{{ route('skydiveuniversity') }}" class="animated fadeInDown"><i class="fa fa-search"></i>{{ trans('titles.promo_aff') }}</a>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                <div class="img-caption-ar">
                    <img src="{{ asset('img/giftcertificates/certificado_empresas.jpg') }}" class="img-responsive" alt="Certificados de Regalo" height="100%" width="100%">
                    <div class="caption-ar">
                        <div class="caption-content">
                            <a href="{{ route('primersalto.promociones') }}" class="animated fadeInDown">{{ trans('titles.promo_gift') }}</a>
                        </div>
                    </div>
                </div>
            </li>
            <li>
                <div class="img-caption-ar">
                    <img src="{{ asset('img/promotions/promovip.jpg') }}" class="img-responsive" alt="Salidas VIP" height="100%" width="100%">
                    <div class="caption-ar">
                        <div class="caption-content">
                            <a href="{{ route('primersalto.vip') }}" class="animated fadeInDown">{{ trans('primersalto.vip') }}</a>
                        </div>
                    </div>
                </div>
            </li>

        </ul>

        <div class="row">
            <div class="col-md-12">
                <div id="instafeed">

                </div>
            </div>
        </div>
    </section>
    <section>
        <h2 class="section-title">{{ trans('titles.testimonials') }} & {{ trans('titles.partners') }}</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="bxslider-controls">
                    <span id="bx-prev5"></span>
                    <span id="bx-next5"></span>
                </div>
                <ul class="bxslider" id="home-block">
                    <li>
                        <blockquote class="blockquote-color">
                            <p>Fue maravilloso estar en este lugar, y aplaudir a lu hija Elsita por conseguir un logro más...
                                todos mi agradecimiento a su instructor Toño ....gracias mil!!!!</p>
                            <footer>Kitty Campos <a href="https://www.facebook.com/kitty.campos.7" class="social-icon-ar sm facebook"><i class="fa fa-facebook"></i></a></footer>
                        </blockquote>
                    </li>
                    <li>
                        <blockquote class="blockquote-color">
                            <p>Gracias Ricardo Montaño por llevarme a las nubes y hacer de mi segundo salto el mejor, lo disfrute enormemente, y ya quiero el tercero</p>
                            <footer>Sol Rosales <a href="#" class="social-icon-ar sm facebook"><i class="fa fa-facebook"></i></a></footer>
                        </blockquote>
                    </li>
                    <li>
                        <blockquote class="blockquote-color">
                            <p>Todo super,la atencion desde que llegas por parte de el personal,las recepcionistas hasta los instructores,muchas gracias estuvo muy bien son super recomendables</p>
                            <footer>Felix Iluminatti <a href="https://www.facebook.com/cesmar.fenix" class="social-icon-ar sm facebook"><i class="fa fa-facebook"></i></a></footer>
                        </blockquote>
                    </li>
                    <li>
                        <blockquote class="blockquote-color">
                            <p>Mi primer salto en paracaías, el primero de muchos gracias SkydiveCuautla </p>
                            <footer>Arturo Sanchez Virgen <a href="https://www.facebook.com/arturo.sanchezvirgen?hc_location=stream" class="social-icon-ar sm facebook"><i class="fa fa-facebook"></i></a></footer>
                        </blockquote>
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-3 col-sm-3 col-xs-6"><a href="http://www.skydivepuebla.com"> <img src="{{ asset('img/partners/logo_puebla.jpg') }}" alt="" class="img-responsive"></a></div>
                    <div class="col-md-3 col-sm-3 col-xs-6"><a href="http://www.uspa.org"> <img src="{{ asset('img/partners/uspa2.jpg') }}" alt="" class="img-responsive"></a></div>
                    <div class="col-md-3 col-sm-3 col-xs-6"><a href="http://www.skydivepuebla.com"> <img src="{{ asset('img/partners/siete.jpg') }}" alt="" class="img-responsive"></a></div>

                </div>
            </div>
        </div>
    </section>

</div>

<div class="modal fade" id="popup" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog " >
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="close" data-dismiss="modal">&times; Cerrar</button>
                <div class="container" style="height: auto">
                    <!--
                    <div class="row">
                        <div class="col-md-12 hidden-sm hidden-xs">

                            <div class="row">
                                <div class="col-md-4 col-sm-8 col-xs-12">
                                    <a href="http://www.skydivepuebla.com/"><img src="{{ asset('img/logos/puebla/logo_plane_puebla_white.png') }}" width="80%" class="img-link" alt="Logo Skydive Puebla"></a>
                                </div>
                                <div class="col-md-4 col-sm-8 col-xs-12">
                                    <a href="http://www.skydivecuautla.com/"><img src="{{ asset('img/logos/cuautla/logo_plane_cuautla_white.png') }}" width="80%" class="img-link" alt="Logo Skydive Cuautla"></a>
                                </div>
                                <div class="col-md-4 col-sm-8 col-xs-12">
                                    <a href="http://www.skydivepuertoescondido.com/"><img src="{{ asset('img/logos/puerto/logo_plane_puerto_white.png') }}" width="80%" class="img-link" alt="Logo Skydive Puerto Escondido"></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 text-center">
                            <h1 class="head-title animated bounceInDown animation-delay-8">¡NO TODAS LAS ZONAS DE SALTO SON IGUALES!</h1>
                            <h2 class="text-center head-subtitle animated fadeInUp animation-delay-14 white" >¡Mereces lo mejor! Existen más cosas a considerar además del precio,</h2>
                            <h2 class="text-center head-subtitle animated fadeInUp animation-delay-14 white" >Grupo Centro Deportivo de Paracaidismo Cuautla te ofrece:</h2>
                        </div>
                    </div>
                    <div class="row margin-top white">
                        <div class="col-md-2 col-xs-4 text-center">
                            <div class="col-lg-3">
                                <i class="fa fa-2x fa-check"></i>
                            </div>
                            <div class="col-lg-9">
                                <p class="text-bold">Seguridad</p>
                            </div>
                        </div>
                        <div class="col-md-2 col-xs-4 text-center">
                            <div class="col-lg-3">
                                <i class="fa fa-2x fa-check"></i>
                            </div>
                            <div class="col-lg-9">
                                <p class="text-bold">Altura</p>
                            </div>
                        </div>
                        <div class="col-md-2 col-xs-4 text-center">
                            <div class="col-lg-3">
                                <i class="fa fa-2x fa-check"></i>
                            </div>
                            <div class="col-lg-9">
                                <p class="text-bold">Calidad</p>
                            </div>
                        </div>
                        <div class="col-md-2 col-xs-4 text-center">
                            <div class="col-lg-3">
                                <i class="fa fa-2x fa-check"></i>
                            </div>
                            <div class="col-lg-9">
                                <p class="text-bold">Instructores Certificados</p>
                            </div>
                        </div>
                        <div class="col-md-2 col-xs-4 text-center">
                            <div class="col-lg-3">
                                <i class="fa fa-2x fa-check"></i>
                            </div>
                            <div class="col-lg-9">
                                <p class="text-bold">Equipos de Primera</p>
                            </div>
                        </div>
                        <div class="col-md-2 col-xs-4 text-center">
                            <div class="col-lg-3">
                                <i class="fa fa-2x fa-check"></i>
                            </div>
                            <div class="col-lg-9">
                                <p class="text-bold">Los Mejores Aviones</p>
                            </div>
                        </div>
                    </div>-->
                    <div class="space">

                    </div>
                    <div class="row">
                        <!--
                        <div class="col-lg-6 hidden-sm hidden-xs">
                            <img src="{{ asset('img/landing/logo_gcdpc.png') }}" class="img-responsive" alt="Centro Deportivo de Paracaidismo Cuautla" style="margin: 0 auto; max-height: 250px;"/>
                            <h3 class="white text-center head-subtitle animated fadeInUp animation-delay-14" style="margin-bottom: 0;">La Empresa de Paracaidismo #1 en México</h3>
                        </div>
                        -->
                        <div class="col-lg-6 col-lg-offset-3 col-xs-12 text-center">
                            <div class="row">
                                <div class="my-video">
                                    <iframe src="https://www.youtube.com/embed/videoseries?list=PLQs7lrjyTTlGH1tb1V61pGldBXKohUdkb&autoplay=1&controls=1&disabled=1&loop=1&enablejsapi=1&html5=1"
                                            frameborder="0" height="100%" width="100%" allowfullscreen id="youtube-video"></iframe>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row text-center" style="min-height: 100px">
                        <div class="col-md-12 col-sm-12">

                            <!--
                            <h3 class="white text-center head-subtitle animated fadeInUp animation-delay-14" style="margin-bottom: 0;">Haz click en la zona de tu preferencia:</h3>
                            -->
                        </div>
                        <div class="space-2">
                        </div>
                        <div class="col-md-12 col-sm-12">
                            <div class="row">
                                <div class="col-md-4 col-sm-8 col-xs-12 logos puebla">
                                    <a href="http://www.skydivepuebla.com/"><img src="{{ asset('img/logos/puebla/logo_plane_puebla_white.png') }}" width="80%" class="img-link" alt="Logo Skydive Puebla"></a>
                                </div>
                                <div class="col-md-4 col-sm-8 col-xs-12 logos cuautla">
                                    <a href="#" onclick="$('#popup').modal('hide');$('#youtube-video').attr('src', '');" id="cuautla-link"><img src="{{ asset('img/logos/cuautla/logo_plane_cuautla_white.png') }}" width="80%" class="img-link" alt="Logo Skydive Cuautla"></a>
                                </div>
                                <div class="col-md-4 col-sm-8 col-xs-12 logos puerto">
                                    <a href="http://www.skydivepuertoescondido.com/"><img src="{{ asset('img/logos/puerto/logo_plane_puerto_white.png') }}" width="80%" class="img-link" alt="Logo Skydive Puerto Escondido"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('customscripts')
    <style>
        @media (max-width: 768px){
            .modal-dialog {
                margin: 40px auto;
            }

        }
        /*
        .modal-dialog {
            position: relative;
            width: auto;
            margin: 5%;
        }
        */
        .modal-body{
            background: url("{{asset('img/modal/LP1_XXGrande.png')}}") no-repeat;
            background-size: 100% 100%;
        }


        .modal-dialog {
            width: 90%;

            margin: 20px auto;
            padding: 0;
        }
        .space {
            height: 300px;
        }

        .modal-content {
            height: auto;
            min-height: 100%;
            border-radius: 0;
        }

        button.close{
            color: white;
            text-shadow: 0 1px 0 #fff;
        }

        @media (min-width: 1367px) {
            .modal-body{
                background: url("{{asset('img/modal/LP1_XXGrande.png')}}") no-repeat;
                background-size: 100% 100%;
            }

            .space {
                height: 350px;
            }
            .modal-dialog {
                width: 90%;

                margin: 20px auto;
                padding: 0;
            }

            .modal-content {
                height: auto;
                min-height: 100%;
                border-radius: 0;
            }

            .my-video{
                height: 350px;
                padding: 40px 40px;
            }

            .puerto {
                margin-top: 0;
                margin-left: 0;
            }
            .logos{
                padding-top: 20px;
                width: 33.33%;
            }
        }

        @media  (max-width: 1366px) {
            .modal-body{
                background: url("{{asset('img/modal/LP1_XGrande.png')}}") no-repeat;
                background-size: 100% 100%;
            }

            .space {
                height: 350px;
            }
            .modal-dialog {
                width: 90%;

                margin: 20px auto;
                padding: 0;
            }

            .my-video{
                height: 350px;
                padding: 50px 50px;
            }


            .modal-content {
                height: auto;
                min-height: 100%;
                border-radius: 0;
            }
            .puerto {
                margin-top: 0;
                margin-left: 0;
            }
        }
        @media  (max-width: 992px) {
            .modal-body{
                background: url("{{asset('img/modal/LP1_Mediana.png')}}") no-repeat;
                background-size: 100% 100%;
            }

            .space {
                height: 400px;
            }
            .modal-dialog {
                width: 90%;

                margin: 20px auto;
                padding: 0;
            }

            .modal-content {
                height: auto;
                min-height: 100%;
                border-radius: 0;
            }

            .my-video{
                height: 400px;
                padding: 40px 40px;
            }

            .puerto {
                margin-top: 0;
                margin-left: 0;
            }

            .logos{
                padding-top: 20px;
                width: 33.33%;
            }
        }

        @media (max-width: 772px) {
            .modal-body{
                background: url("{{asset('img/modal/LP1_Mediana.png')}}") no-repeat;
                background-size: 100% 100%;
            }

            .space {
                height: 350px;
            }
            .modal-dialog {
                width: 90%;

                margin: 20px auto;
                padding: 0;
            }

            .modal-content {
                height: auto;
                min-height: 100%;
                border-radius: 0;
            }

            .my-video{
                height: 350px;
                width: 600px;
                padding: 40px 40px;
            }

            .puerto {
                margin-top: 0;
                margin-left: 0;
            }
            .logos{
                padding-top: 20px;
                width: 30%;
            }
        }

        @media (max-width: 450px) {
            .modal {
                position: fixed;
                top: 3%;
                right: 3%;
                left: 3%;
                width: auto;
                margin: 0;
            }

            .modal-body{
                height: 60%;
                background: url("{{asset('img/modal/LP1_Chica.png')}}") no-repeat;
                background-size: 100%;
            }

            .space {
                height: 370px;
            }

            .space-2{
                height: 40px;

            }
            .modal-dialog {
                width: 100%;
                margin: 20px auto;
                padding: 0;
            }

            .modal-content {
                height: auto;
                min-height: 100%;
                border-radius: 0;
            }

            .my-video{
                height: auto;
                width: inherit;
                padding: 0;
            }

            .puerto {
                margin-top: 30px;
                margin-left: 30%;
            }
            .logos{
                padding: 0;
                width: 50%;
            }
        }

        @media (max-width: 330px) {

            .modal {
                position: fixed;
                top: 3%;
                right: 3%;
                left: 3%;
                width: auto;
                margin: 0;
            }

            .modal-body{
                height: 60%;
                background: url("{{asset('img/modal/LP1_XChica.png')}}") no-repeat;
                background-size: 100%;
            }

            .space {
                height: 350px;
            }

            .space-2{
                height: 0;

            }
            .modal-dialog {
                width: 90%;
                margin: 20px auto;
                padding: 0;
            }

            .modal-content {
                height: auto;
                min-height: 100%;
                border-radius: 0;
            }

            .my-video{
                height: auto;
                width: inherit;
                padding: 0;
            }

            .logos{
                padding: 0;
                width: 50%;
            }
        }

        /**
            La Cagas
        **/

        .white {
            color: white !important;
            text-shadow: 2px 2px black;
            font-weight: bold;
        }
        h1.head-title {
            color: white !important;
            font-weight: bolder;
            font-size: 3em;
            text-shadow: 1px 2px black !important;
            font-family: Arial !important;
            margin-bottom: 0px;
        }

        h2.head-title{
            color: white;
            font-size: 1.5em;
            font-weight: bold;
        }

        h2.head-title span.cuautla {
            color: #0099da;
            font-size: 1.3em;
        }
        h2.head-title span.puebla {
            color: #e73c3c;
            font-size: 1.3em;
        }
        #header-full .secondary-color{
            color: white;
            font-weight: bold;
        }

        #header-full p {
            font-weight: bolder;
            font-size: 1em;
            text-shadow: 1px 2px 2px rgba(0, 0, 0, 0.75)
        }

        @media (min-width: 1200px){
            .header-full-icons .icon-ar.icon-ar-xl-lg {
                width: 30px;
                height: 30px;
                font-size: 17px;
                line-height: 1.8;
            }

        }

        @media (min-width: 1024px) {
            .hidden-md{
                display: none;
                visibility: hidden;
            }
        }

        @media (max-width: 1024px){
            a.feature-icon {
                width: 100%;
            }

            .hidden-sm{
                display: none;
                visibility: hidden;
            }
        }

        .orange {
            color: rgb(223, 91, 12) !important;
            font-weight: bold !important;
            font-size: 1.7em !important;
            text-shadow: 1px 1px 1px black !important;
        }

        .blue {
            color: #0099da !important;
            font-weight: bold !important;
            font-size: 1.8em !important;
        }

        ul li span {
            font-size: 0.8em;
        }

        .text-hidden{
            font-weight: normal !important;
        }

        div.text-main{
            border-bottom: dashed;
            border-width: 0.5px;
            margin-bottom: 10px;
            padding-bottom: 10px;
        }

        .mas ,.menos{
            cursor: pointer;
        }

        div.text-main div i {
            cursor:pointer;
        }

        div.text-main div i:hover {
            color: #0099da;
        }

        .img-link {
            opacity: 0.7;
        }

        .img-link:hover {
            opacity: 1;
        }

        .text-bold {
            font-size: 1.4em !important;
        }
    </style>
    <script>
        $(function(){
            $("#popup").modal();

        });
    </script>
@endsection