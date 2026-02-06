<!DOCTYPE html>
<html lang="en">

@include('parts.main.head')

        <!-- Preloader -->
<div id="preloader">
    <div id="status">&nbsp;</div>
</div>

<body>

<div id="sb-site" style="height: 100vh">
    <div class="boxed" style="height: auto">
        <header id="header-full" style="height: auto">
            <div class="wrap-primary" style="height: auto">
                <div class="container" style="height: auto">
                    <div class="row text-center" >
                        <div class="col-md-4 col-sm-12">
                            <a href="http://www.skydivepuebla.com/"><img src="{{ asset('img/logos/puebla/logo_plane_puebla_white.png') }}" width="80%" alt="Logo Skydive Puebla" class="img-link"></a>
                            <!--<button class="btn btn-danger btn-lg btn-ar" id="puebla">
                                Entrar
                            </button>-->
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <a href="http://www.skydivecuautla.com/"><img src="{{ asset('img/logos/cuautla/logo_plane_cuautla_white.png') }}" width="80%" alt="Logo Skydive Cuautla" class="img-link"></a>
                            <!--<button style="background-color: #e75629; background: linear-gradient(to bottom, #e75629 5%, #e75629 100%); border: 1px solid #e75629;" class="btn btn-primary btn-lg btn-ar" id="cuautla">
                                Entrar
                            </button>-->
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <a href="http://www.skydivepuertoescondido.com/"><img src="{{ asset('img/logos/puerto/logo_plane_puerto_white.png') }}" width="80%"  alt="Logo Skydive Puerto Escondido"  class="img-link"></a>
                            <!--<button class="btn btn-warning btn-lg btn-ar" id="puertoescondido">
                                Entrar
                            </button>-->
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-sm-12 text-center">
                            <img src="{{ asset('img/gcpdc_logo.png') }}" class="img-responsive text-center" alt="Centro Deportivo de Paracaidismo Cuautla"/>
                        </div>
                        <div class="col-lg-8 col-sm-12 text-center">
                            <!--<h1 class="head-title animated bounceInDown animation-delay-8">Centro Deportivo de Paracaidismo Cuautla</h1>-->
                            <h2 class="secondary-color text-center head-subtitle animated fadeInUp animation-delay-14">La empresa de paracadismo #1 en México</h2>
                            <h2 class="head-title animated bounceInDown animation-delay-8 orange">
                                ¿Por qué saltar con Grupo Skydive Cuautla es lo mejor para tí?
                            </h2>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-sm-12">
                            <div class="wrap-video">
                                <div class="video" style="box-shadow: 10px 10px 5px rgba(41, 41, 41, 0.93);">
                                    <iframe src="https://www.youtube.com/embed/videoseries?list=PLQs7lrjyTTlGH1tb1V61pGldBXKohUdkb&autoplay=0&controls=0&disabled=1&loop=1&enablejsapi=1&html5=1" frameborder="0" allowfullscreen></iframe>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <!--<h2 class="head-title animated bounceInDown animation-delay-8 orange">
                                ¿Por qué saltar con Grupo Skydive Cuautla es lo mejor para tí?
                            </h2>-->
                            <div class="row" style="">
                                <div class="col-xs-10 text-main">
                                    <p>Para nosotros tu seguridad es PRIORIDAD.</p>
                                    <p style="display: none;" class="text-hidden " id="text-1">Contamos con aviones y equipos modernos;
                                        los cuales se rigen por altos estándares de mantenimiento y
                                        operación avalados por autoridades aeronáuticas mundiales como FAA y DGAC.</p>
                                </div>
                                <div class="col-xs-2">
                                    <i id="show-1" class="fa fa-lg mas" onclick="$('.text-hidden').hide();$('.menos').hide();$('.mas').show();$('#text-1').show(); $('#show-1').hide(); $('#hide-1').show();"><small>ver más</small></i>
                                    <i id="hide-1" style="display: none;" class="fa fa-lg menos " onclick="$('#text-1').hide(); $('#hide-1').hide(); $('#show-1').show();"><small>ver menos</small></i>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-10 text-main">
                                    <p>
                                        Consideramos la capacitación de los instructores como la base
                                        de nuestra operación.
                                    </p>
                                    <p style="display: none;" class="text-hidden " id="text-2">
                                        Por ello, están certificados bajo las normativas
                                        dictadas por la USPA (United States Parachute Association, ver <a style="color: orange" href="http://uspa.org/Drop-Zone-Locator/country/MX">enlace</a>).
                                    </p>
                                </div>
                                <div class="col-xs-2">
                                    <i id="show-2" class="fa fa-lg mas" onclick="$('.text-hidden').hide();$('.menos').hide();$('.mas').show();$('#text-2').show(); $('#show-2').hide(); $('#hide-2').show();"><small>ver más</small></i>
                                    <i id="hide-2" style="display: none;" class="fa fa-lg menos" onclick="$('#text-2').hide(); $('#hide-2').hide(); $('#show-2').show();"><small>ver menos</small></i>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-10 text-main">
                                    <p>
                                        Somos la única empresa Certificada en México.
                                    </p>
                                    <p style="display: none;" class="text-hidden " id="text-3">
                                        Ya que poseemos altos estándares de seguridad, capacitación y servicio.
                                        Contamos con la mayor flota de aviones del país, exclusivos
                                        para paracaidismo.
                                    </p>
                                </div>
                                <div class="col-xs-2">
                                    <i id="show-3" class="fa fa-lg mas" onclick="$('.text-hidden').hide();$('.menos').hide();$('.mas').show();$('#text-3').show(); $('#show-3').hide(); $('#hide-3').show();"><small>ver más</small></i>
                                    <i id="hide-3" style="display: none;" class="fa fa-lg menos" onclick="$('#text-3').hide(); $('#hide-3').hide(); $('#show-3').show();"><small>ver menos</small></i>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xs-10 text-main">
                                    <p>
                                        Nuestros programas de capacitación han permitido,
                                    </p>
                                    <p style="display: none;" class="text-hidden " id="text-4">
                                        que varios de nuestros estudiantes obtengan records nacionales y mundiales.
                                    </p>
                                </div>
                                <div class="col-xs-2">
                                    <i id="show-4" class="fa fa-lg mas" onclick="$('.text-hidden').hide();$('.menos').hide();$('.mas').show();$('#text-4').show(); $('#show-4').hide(); $('#hide-4').show();"><small>ver más</small></i>
                                    <i id="hide-4" style="display: none;" class="fa fa-lg menos" onclick="$('#text-4').hide(); $('#hide-4').hide(); $('#show-4').show();"><small>ver menos</small></i>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xs-10 text-main">
                                    <p>
                                        Somos la única empresa Certificada en México,
                                    </p>
                                    <p style="display: none;" class="text-hidden " id="text-5">
                                        que posee altos
                                        estándares de seguridad, capacitación y servicio. Además,
                                        organizamos campamentos, competencias, boogies, records y eventos
                                        de nivel intencacional, donde podrás interactuar con los mejores
                                        paracaidistas del mundo.
                                    </p>
                                </div>
                                <div class="col-xs-2">
                                    <i id="show-5" class="fa fa-lg mas" onclick="$('.text-hidden').hide();$('.menos').hide();$('.mas').show();$('#text-5').show(); $('#show-5').hide(); $('#hide-5').show();"><small>ver más</small></i>
                                    <i id="hide-5" style="display: none;" class="fa fa-lg menos" onclick="$('#text-5').hide(); $('#hide-5').hide(); $('#show-5').show();"><small>ver menos</small></i>
                                </div>
                            </div>

                            <div class="row ">
                                <div class="col-xs-10 text-main">
                                    <p>
                                        Somos seleccionados por las mejores empresas.
                                    </p>
                                    <p style="display: none;" class="text-hidden " id="text-6">
                                        Gracias a nuestra excelente reputación y profesionalismo, destacando la calidad
                                        de nuestro servicio.
                                    </p>
                                </div>
                                <div class="col-xs-2">
                                    <i id="show-6" class="fa fa-lg mas" onclick="$('.text-hidden').hide();$('.menos').hide();$('.mas').show();$('#text-6').show(); $('#show-6').hide(); $('#hide-6').show();"><small>ver más</small></i>
                                    <i id="hide-6" style="display: none;" class="fa fa-lg menos" onclick="$('#text-6').hide(); $('#hide-6').hide(); $('#show-6').show();"><small>ver menos</small></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                    </div>
                    <div class="row text-center " style="min-height: 100px">
                        <div class="col-md-3 col-sm-12">
                            <!--<h2 class="secondary-color text-center head-subtitle animated fadeInUp animation-delay-14 orange">¡Elige siempre la mejor opción!</h2>-->
                            <h3 class="secondary-color text-center head-subtitle animated fadeInUp animation-delay-14">ve a la zona de tu preferencia:</h3>
                        </div>
                        <div class="col-md-9 col-sm-12">
                            <div class="row">
                                <div class="col-md-4 col-sm-12">
                                    <a href="http://www.skydivepuebla.com/"><img src="{{ asset('img/logos/puebla/logo_plane_puebla_white.png') }}" width="80%" class="img-link"></a>
                                    <!--<button class="btn btn-danger btn-lg btn-ar" id="puebla">
                                        Entrar
                                    </button>-->
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <a href="http://www.skydivecuautla.com/"><img src="{{ asset('img/logos/cuautla/logo_plane_cuautla_white.png') }}" width="80%" class="img-link"></a>
                                    <!--<button style="background-color: #e75629; background: linear-gradient(to bottom, #e75629 5%, #e75629 100%); border: 1px solid #e75629;" class="btn btn-primary btn-lg btn-ar" id="cuautla">
                                        Entrar
                                    </button>-->
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <a href="http://www.skydivepuertoescondido.com/"><img src="{{ asset('img/logos/puerto/logo_plane_puerto_white.png') }}" width="80%" class="img-link"></a>
                                    <!--<button class="btn btn-warning btn-lg btn-ar" id="puertoescondido">
                                        Entrar
                                    </button>-->
                                </div>
                            </div>
                            <div class="row">
                                <label for="skydive">
                                    <input type="checkbox" value="true" name="remember" id="remember" class=""> Recordar mi selección
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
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
<script src="{{ asset('js/jQuery/jQuery-2.1.4.min.js') }}"></script>
<script src="{{ asset('js/jQuery/jquery.cookie.js') }}"></script>
<script src="{{ asset('js/shorten/jquery.shorten.js') }}"></script>

<style>

    @keyframes animatedBackgroundDownUp {
        from { background-position: 0 0; }
        to { background-position: 0 100%; }
    }

    body {
        background: url("{{asset('img/background_cuautla_landing.jpg')}}") no-repeat center center fixed;
        -webkit-background-size: cover;
        -moz-background-size: cover;
        -o-background-size: cover;
        background-size: cover;

    }

    /*
    .wrap-primary {
        background-color: rgba(0, 64, 90, 0.60);
    }

    #header-full {
        background: url("{{asset('img/background_cuautla_landing.jpg')}}") no-repeat 0 0;
        animation: animatedBackgroundDownUp 20s linear infinite;
    }*/
    @media(max-width: 1367px)  and (min-width: 995px){
        #header-full {
            background-image: url("{{asset('img/background_cuautla_landing.jpg')}}");
        }
    }


    h1.head-title {
        color: rgb(223, 91, 12) !important;
        font-weight: bolder;
        font-size: 3em;
        text-shadow: 2px 2px white !important;
        font-family: AlienItalic !important;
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

</style>

<script>

    $(document).ready(function() {
        var cookie = $.cookie("skydive");
        if(cookie!=null){
            window.location.href = cookie;
        }
    });


    $(".text-preview").shorten({
        moreText: 'ver mas',
        lessText: 'ver menos',
        showChars: 90
    });

    $(".text-preview-2").shorten({
        moreText: 'ver mas',
        lessText: 'ver menos',
        showChars: 100
    });

    $(".text-preview-3").shorten({
        moreText: 'ver mas',
        lessText: 'ver menos',
        showChars: 90
    });

    $(".text-preview-4").shorten({
        moreText: 'ver mas',
        lessText: 'ver menos',
        showChars: 90
    });

    $(".text-preview-5").shorten({
        moreText: 'ver mas',
        lessText: 'ver menos',
        showChars: 90
    });


    $(".btn").click(function(){

        if($.cookie("skydive")==null){
            $btn = $(this).attr("id");
            url = "http://www.skydive"+$btn+".com";

            if($("#remember:checked").val()=="true"){
                $.cookie("skydive",url, { expires: 7 , path: '/' });
            }

            window.location.href = url;
        } else {
            $btn = $(this).attr("id");
            url = "http://www.skydive"+$btn+".com";

            if($("#remember:checked").val()=="true"){
                $.cookie("skydive",url, { expires: 7, path: '/'  });
            }

            window.location.href = url;
        }
    });

</script>

</body>

</html>
