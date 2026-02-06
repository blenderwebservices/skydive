<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <title>Artificial Reason</title>

    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" />

    <meta name="description" content="">

    <!-- CSS -->
    <link href="{{ asset('css/preload.css') }}" rel="stylesheet">

    <!-- Compiled in vendors.js -->
    <!--
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-switch.min.css" rel="stylesheet">
    <link href="assets/css/font-awesome.min.css" rel="stylesheet">
    <link href="assets/css/animate.min.css" rel="stylesheet">
    <link href="assets/css/slidebars.min.css" rel="stylesheet">
    <link href="assets/css/lightbox.css" rel="stylesheet">
    <link href="assets/css/jquery.bxslider.css" rel="stylesheet" />
    <link href="assets/css/buttons.css" rel="stylesheet">
    -->

    <link href="{{ asset('css/vendors.css') }}" rel="stylesheet">
    <link href="{{ asset('css/syntaxhighlighter/shCore.css') }}" rel="stylesheet" >

    <link href="{{ asset('css/style-blue.css') }}" rel="stylesheet" title="default">
    <link href="{{ asset('css/width-full.css') }}" rel="stylesheet" title="default">



    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="{{ asset('js/html5shiv.min.js')}}"></script>
    <script src="{{ asset('js/respond.min.js') }}"></script>
    <![endif]-->
</head>

<!-- Preloader -->
<div id="preloader">
    <div id="status">&nbsp;</div>
</div>

<body>

<div id="sb-site">
    <div class="boxed">

        @include('parts.main.header')
        <header id="header-full">
            <div class="wrap-primary">
                <div class="container">
                    <h1 class="head-title animated bounceInDown animation-delay-8">Grupo Centro Deportivo de Paracaidismo Cuautla</h1>
                    <!--<img src="{{ asset('img/logo_cuautla_min.png') }}" alt="" class="aligncenter head-full-logo animated bounceIn animation-delay-5">-->
                    <h2 class="custom-cuautla secondary-color text-center head-subtitle animated fadeInUp animation-delay-14">Contamos con las Unicas Zonas de Salto Certificadas en México</h2>
                    <p class="custom-cuautla lead text-center animated fadeInUp animation-delay-14">
                        Desde 1991, hemos sido el principal promotor del paracaidismo en México, contamos con las Mejores Instalaciones, los Aviones mas Seguros,
                        y los Instructores mejor Capacitados. Ven y vive esta experiencia con nosotros.
                        <br>

                    </p>
                    <div class="video-container text-center">
                        <iframe width="80%" height="500" src="https://www.youtube.com/embed/_1j7yoeyB1I" frameborder="0" allowfullscreen></iframe>
                    </div>
                    <div class="text-center">
                        <span class="button-wrap">
                            <a href="{{ route('primersalto.tandem') }}" class="button button-pill button-raised button-primary ">{{ trans('pagetext.rep_btn') }}</a>
                        </span>
                    </div>
                    <br>
                    <h4 class="lead text-center animated fadeInUp animation-delay-14">
                        Contamos con 3 zonas de Salto
                        <small>(haz click en alguna para ir)</small>
                    </h4>


                    <div class="row header-full-icons text-center">
                        <div class="col-lg-12 feature-container">
                            <a href="{{ route('home') }}" onclick="$.cookie('site','http://skydivecuautla.com/', { expires : 3 })" class="feature-icon col-lg-4 col-xs-12">
                                <i ><img src="{{ asset('img/logos/cuautla200x180.png') }}" alt="Logo Skydive Cuautla"/></i>
                                <h4 class="cuautla">Skydive Cuautla</h4>
                            </a>

                            <input type="text" style="display: none;" onclick="$.cookie('site','http://skydivepuebla.com/', { expires : 3 })" value="puebla">
                            <a href="http://skydivepuebla.com/" type="submit" class="feature-icon  col-lg-4 col-xs-12">
                                <i ><img src="{{ asset('img/logos/puebla200x180.png') }}" alt="Logo Skydive Puebla" /></i>
                                <h4 class="puebla">Skydive Puebla</h4>
                            </a>

                            <a href="http://skydivepuertoescondido.com/" onclick="$.cookie('site','http://skydivepuerto.com/', { expires : 3 })" class="feature-icon col-lg-4 col-xs-12">
                                <i><img src="{{ asset('img/logos/puerto200x180.png') }}" alt="Logo Skydive Puerto Escondido" /></i>
                                <h4 class="puerto">Skydive Puerto Escondido</h4>
                            </a>

                        </div>
                    </div>

                    <div class="row header-full-icons text-center custom-cuautla">
                        <h3 class="lead text-center animated fadeInUp animation-delay-14">
                            Contamos con las Siguientes Certificaciones:
                        </h3>
                        <div class="col-sm-2 animated fadeInDown animation-delay-19">
                            <span class="icon-ar icon-ar-circle icon-ar-xl-lg icon-ar-white icon-ar-inverse"><i class="fa fa-check"></i></span>
                            <h3>USPA</h3>
                            <p class="text-center">United States Parachute Association</p>
                        </div>
                        <div class="col-sm-2 animated fadeInDown animation-delay-21">
                            <span class="icon-ar icon-ar-circle icon-ar-xl-lg icon-ar-white icon-ar-inverse"><i class="fa fa-check"></i></span>
                            <h3>FAA</h3>
                            <p class="text-center">Federal Aviation Administration.</p>
                        </div>
                        <div class="col-sm-2 animated fadeInDown animation-delay-22">
                            <span class="icon-ar icon-ar-circle icon-ar-xl-lg icon-ar-white icon-ar-inverse"><i class="fa fa-check"></i></span>
                            <h3>DGAC</h3>
                            <p class="text-center">Direccion General de Aeronautica Civil.</p>
                        </div>
                        <div class="col-sm-2 animated fadeInDown animation-delay-20">
                            <span class="icon-ar icon-ar-circle icon-ar-xl-lg icon-ar-white icon-ar-inverse"><i class="fa fa-check"></i></span>
                            <h3>Skydive University</h3>
                            <p class="text-center">Professional Skydiving Instruction in USA and the World.</p>
                        </div>
                        <div class="col-sm-2 animated fadeInDown animation-delay-20">
                            <span class="icon-ar icon-ar-circle icon-ar-xl-lg icon-ar-white icon-ar-inverse"><i class="fa fa-check"></i></span>
                            <h3>FEMEDA</h3>
                            <p class="text-center">Federacion Mexicana de Aeronautica.</p>
                        </div>
                        <div class="col-sm-2 animated fadeInDown animation-delay-20">
                            <span class="icon-ar icon-ar-circle icon-ar-xl-lg icon-ar-white icon-ar-inverse"><i class="fa fa-check"></i></span>
                            <h3>Others</h3>
                            <p class="text-center">Other Certifications.</p>
                        </div>
                    </div>
                    <!--
                    <br>
                    <h4 class="lead text-center animated fadeInUp animation-delay-14">
                        Te Invitamos a ver el Siguiente Video
                    </h4>

                    <div class="row header-full-icons text-center">
                        <div class="col-lg-12">
                            <iframe width="560" height="315" src="https://www.youtube.com/embed/WNtQXc0mr7Y" frameborder="0" allowfullscreen></iframe>
                        </div>
                    </div>
                    -->
                </div>
            </div>
        </header>

        <section class="wrap-dark-color">
            <div class="container">

            </div>
        </section>

    </div> <!-- boxed -->
</div> <!-- sb-site -->


<!-- Scripts -->
<!-- Compiled in vendors.js -->
<!--
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/jquery.cookie.js"></script>
<script src="assets/js/imagesloaded.pkgd.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/bootstrap-switch.min.js"></script>
<script src="assets/js/wow.min.js"></script>
<script src="assets/js/slidebars.min.js"></script>
<script src="assets/js/jquery.bxslider.min.js"></script>
<script src="assets/js/holder.js"></script>
<script src="assets/js/buttons.js"></script>
<script src="assets/js/jquery.mixitup.min.js"></script>
<script src="assets/js/circles.min.js"></script>
<script src="assets/js/masonry.pkgd.min.js"></script>
<script src="assets/js/jquery.matchHeight-min.js"></script>
-->

<script src="{{ asset('js/vendors.js') }}"></script>

<!-- Syntaxhighlighter -->
<script src="{{ asset('js/syntaxhighlighter/shCore.js') }}"></script>
<script src="{{ asset('js/syntaxhighlighter/shBrushXml.js') }}"></script>
<script src="{{ asset('js/syntaxhighlighter/shBrushJScript.js') }}"></script>

<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/home_full.js') }}"></script>

<style>

    .custom-cuautla{
        background-color: transparent;
        color: #fff;
        margin: 0;
        padding-top: 15px;
        padding-left: 0;
        padding-bottom: 25px;
        padding-right: 0;
    }

    #header-full .lead{
        width: 100%;
        max-width: none;
        margin: 0 0;
    }

    #header-full h3{
        color: #fff;
    }

    .feature-icon i img {
        transition: width 1s, height 1s;
        -moz-transition: width 1s, height 1s; /* Firefox 4 */
        -webkit-transition: width 1s, height 1s; /* Safari and Chrome */
        -o-transition: width 1s, height 1s; /* Opera */
        -ms-transition: width 1s, height 1s; /* IE9 (maybe) */

    }

    .feature-icon i img:hover{
        width: 70%;
        height: 70%;
    }

    @media (max-width: 768px){
        .feature-icon i img:hover{
            width: 30%;
            height: 30%;
        }
    }




</style>

<script>
    /*var sitePreferred = $.cookie("site");
    if(sitePreferred!=null){
        window.location.href = sitePreferred;
    }*/

</script>

</body>

</html>
