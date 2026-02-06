@extends('layouts.main')

@section('title', 'Principal')

@section('content')

    <header id="page-home" class="wrap-polygons ar-intro-product">
        <div class="container text-center" id="animate-area">
            <div class="row">
                <div class="col-lg-12">
                    <div class="container" style="height: auto">
                        <div class="row">
                            <div class="col-lg-12">
                                <img src="{{ asset('img/landing/logo_gcdpc.png') }}"
                                     class="img-responsive"
                                     alt="Logo Centro Deportivo de Paracaidismo Cuautla"
                                     style="margin: 0 auto;
                             max-height: 250px;"/>
                                <h1
                                        class="text-center head-subtitle animated fadeInUp animation-delay-14"
                                        style="color: white; text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black; font-weight: bold;">
                                    La Empresa de Paracaidismo #1 en México
                                </h1>
                            </div>
                            <div class="col-lg-6 col-lg-offset-3 col-xs-12 text-center">
                                <div class="row">
                                    <div class="my-video" >
                                        <iframe
                                                src="https://www.youtube.com/embed/videoseries?list=PLQs7lrjyTTlGH1tb1V61pGldBXKohUdkb&autoplay=0&controls=1&disabled=1&loop=1&enablejsapi=1&html5=1"
                                                frameborder="0"
                                                height="100%"
                                                width="100%"
                                                allowfullscreen
                                                style="min-height: 350px;"
                                        >

                                        </iframe>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="footer-widget">
                                    <h2 class="footer-widget-title animated fadeInUp animation-delay-14" style="color: white;">Contamos con 3 Zonas de Salto:</h2>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <a href="http://skydivecuautla.com/" class="thumbnail"><img src="{{ asset('img/thumbnails/pag_cuautla.jpg') }}" class="img-responsive" alt="Zona de Salto en Cuautla"></a>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <a href="http://skydivepuebla.com/" class="thumbnail"><img src="{{ asset('img/thumbnails/pag_puebla.jpg') }}" class="img-responsive" alt="Zona de Salto en Puebla"></a>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <a href="http://skydivepuertoescondido.com/" class="thumbnail"><img src="{{ asset('img/thumbnails/pag_puerto.jpg') }}" class="img-responsive" alt="Zona de Salto en Puerto Escondido"></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- row -->
                    </div>
                </div>
            </div>
        </div>
    </header>

    <aside id="footer-widgets" style="margin-top: 0px; border: none;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 class=" animated fadeInUp animation-delay-14 footer-widget-title">
                        Contamos con:
                    </h2>
                    <div class="row">
                        <div class="col-md-4 col-sm-6">
                            <div class="text-icon wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                <span class="icon-ar icon-ar-lg"><i class="fa fa-globe"></i></span>
                                <div class="text-icon-content">
                                    <h3 class="no-margin">Zonas de Salto Certificadas</h3>
                                    <p>la Asociacion de Paracaidismo de Estados Unidos (USPA <a href="http://uspa.org">ver sitio</a>), es la que rige el
                                        deporte en toda América, nosotros formamos parte de los "Foreign Affiliates" como la
                                        <b>Única</b> empresa certificada con varias zonas de salto. <i><a href="http://uspa.org/Drop-Zone-Locator/country/MX">ver fuente</a></i>.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="text-icon wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                <span class="icon-ar icon-ar-lg"><i class="fa fa-plane"></i></span>
                                <div class="text-icon-content">
                                    <h3 class="no-margin">Aviones Dedicados</h3>
                                    <p>Nuestros aviones están especialmente modificados en base a las regulaciones para la
                                        práctica del paracaidismo. Además cuentan con certificaciones Nacionales e Internacionales,
                                        por parte de la Dirección General de Aeronáutica Civil (DGAC), Federal Aviation Administration (FAA),
                                        Fédération Aéronautique Internationale (FAI), entre otras.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="text-icon wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                <span class="icon-ar icon-ar-lg"><i class="fa fa-check"></i></span>
                                <div class="text-icon-content">
                                    <h3 class="no-margin">Instructores Certificados </h3>
                                    <p>Los instructores en Skydive Cuautla, Skydive Puebla y Skydive Puerto Escondido pasan por
                                        una serie de capacitaciones rigurosas y de alta calidad.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 col-sm-6">
                            <div class="text-icon wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                <span class="icon-ar icon-ar-lg"><i class="fa fa-book"></i></span>
                                <div class="text-icon-content">
                                    <h3 class="no-margin">Cursos de Paracaidismo</h3>
                                    <p>Somos partners de Skydive University, lo que significa que estamos capacitados para
                                        instruir y entrenar nuevos paracaidistas, desde su salto tandem hasta la especialización
                                        en ciertas áeras como Wingsuit, Free Style, Belly y Formaciones.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="text-icon wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                <span class="icon-ar icon-ar-lg"><i class="fa fa-usd"></i></span>
                                <div class="text-icon-content">
                                    <h3 class="no-margin">Distribuidores Oficiales</h3>
                                    <p>Tenemos como aliados a grandes empresas de fabricación y distribución de equipos, piezas y refaciones de paracaídas.
                                        Así como también contamos con el unico Rigger de México, capaz de revisar y hacer modificaciones en equipos.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="text-icon wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                <span class="icon-ar icon-ar-lg"><i class="fa fa-line-chart"></i></span>
                                <div class="text-icon-content">
                                    <h3 class="no-margin">Récord de Seguridad en Salto Tandem</h3>
                                    <p>25 años de Saltos Tandem nos respaldan.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div> <!-- container -->
    </aside> <!-- footer-widgets -->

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

    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="row hidden-md hidden-lg">
                        <img src="{{ asset('newlanding/landing-Page1.0-responsive.png') }}" usemap="#OfferMap" alt="Promociones Marzo" class="img img-responsive">
                        <map name="OfferMap" id="OfferMap" style="cursor:pointer;">
                            <area alt="Ir a Pagina Principal" title="Ir a Pagina Principal" href="{{route('primersalto')}}" shape="rect" coords="234,0,449,63" />
                            <area alt="Llamar Ahora" title="Llamar Ahora" href="tel:+525555178529" shape="rect" coords="1,83,231,0" />
                            <area alt="Reservar Ahora" title="Reservar Ahora" href="{{route('online.step.one',[1])}}" shape="rect"coords="17,864,425,1000" />
                        </map>
                    </div>
                    <div class="row hidden-xs hidden-sm">
                        <img src="{{ asset('newlanding/landing-Page1.0.png') }}" usemap="#OfferMapSm" alt="Promociones Marzo" class="img img-responsive">
                        <map name="OfferMapSm" id="OfferMapSm" style="cursor:pointer; ">
                            <area alt="Ir a Pagina Principal" title="Ir a Pagina Principal" href="{{route('primersalto')}}" shape="rect" coords="522,0,897,96" />
                            <area alt="Llamar Ahora" title="Llamar Ahora" href="tel:+525555178529" shape="rect" coords="517,2,1,124" />
                            <area alt="Reservar Ahora" title="Reservar Ahora" href="{{route('online.step.one',[1])}}" shape="rect" coords="517,665,873,783" />
                        </map>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 col-sm-8">
                            <a href="http://uspa.org/Drop-Zone-Locator/country/MX">
                                <img src="{{ asset('newlanding/Landing-Page1.3.png') }}" class="img img-responsive">
                            </a>
                            <a href="{{ route('instalaciones.aviones') }}">
                                <img src="{{ asset('newlanding/Landing-Page1.4.png') }}" class="img img-responsive">
                            </a>
                            <a href="{{ route('skydiveuniversity') }}">
                                <img src="{{ asset('newlanding/Landing-Page1.5.png') }}" class="img img-responsive">
                            </a>
                            <a href="{{ route('instalaciones.staff') }}">
                                <img src="{{ asset('newlanding/Landing-Page1.6.png') }}" class="img img-responsive">
                            </a>
                        </div>
                        <div class="col-xs-12 col-sm-4">
                            <a href="{{route('primersalto')}}">
                                <img src="{{ asset('newlanding/Landing-Page1.912.png') }}" class="img img-responsive">
                            </a>
                            <img src="{{ asset('newlanding/Landing-Page1.911.png') }}" class="img img-responsive">
                            <a href="">
                                <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3779.1470292525532!2d-98.89410548542796!3d18.702234487303468!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ce66c454310a15%3A0xf47ad91badb2b47c!2sSkydive+Cuautla!5e0!3m2!1ses-419!2smx!4v1488485554324"
                                        width="100%"
                                        height="300"
                                        frameborder="0"
                                        style="border:0"
                                        allowfullscreen>

                                </iframe>
                            </a>
                            <a href="https://www.instagram.com/skydivecuautla/">
                                <img src="{{ asset('newlanding/Landing-Page1.7.png') }}" class="img img-responsive">
                            </a>
                            <a href="https://www.youtube.com/user/THEskydivecuautla">
                                <img src="{{ asset('newlanding/Landing-Page1.8.png') }}" class="img img-responsive">
                            </a>
                            <a href="https://www.facebook.com/SkydiveCuautla/">
                                <img src="{{ asset('newlanding/Landing-Page1.9.png') }}" class="img img-responsive">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('customscripts')
    <style>
        /*
         * Otra Vez La Cagaste
         */
        @media(min-width: 768px){
            .modal-dialog {
                width: 900px;
                margin: 0 auto !important;
            }
        }
        .modal-body{
            padding: 0;
        }

        .row{
            margin:0;
        }
        /*
        *
        */
        .wrap-polygons {
            background-image: url('{{ asset('img/background_main_pto_alternative.jpg') }}');
            background-position: left bottom;
            background-repeat: no-repeat;

            animation: animatedBackgroundUpDown 30s linear infinite;

        }

        @keyframes animatedBackgroundUpDown {
            from { background-position: 0 0; }
            to { background-position: 0 100%; }
        }


        @keyframes animatedBackgroundDownUp {
            from { background-position: 0 100%; }
            to { background-position: 0 0; }
        }

        #animate-area   {
            background-image: url('{{ asset('img/bg_moving_clouds_1500x600.png') }}');
            background-repeat: no-repeat;
            background-position: 0px 0px;

            animation: animatedBackgroundDownUp 20s linear infinite;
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
            $('#myModal').modal('show');
        });
    </script>
@endsection