<!DOCTYPE html>
<!--[if lt IE 7]><html class="no-js lt-ie10 lt-ie9 lt-ie8 lt-ie7 "> <![endif]-->
<!--[if IE 7]><html class="no-js lt-ie10 lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]><html class="no-js lt-ie10 lt-ie9"> <![endif]-->
<!--[if IE 9]><html class="no-js lt-ie10"> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js">
<!--<![endif]-->

<head>

    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">


    <title>{{ trans('titles.main') }} - @yield('title')</title>

    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" />
    <link rel="alternate" hreflang="en" href="http://www.skydivecuautla.com/en">
    <meta name="description" content="Paracaidismo Cuautla te reta a experimentar este deporte extremo, la más excitante experiencia
        de tu vida, cumplimos y superamos las expectativas que todos tenemos cuando soñamos con volar">
    <meta name="Keywords" content="paracaidismo, paracaidas, salto en paracaidas, caida libre, salto tandem, skyjump, salto,
         diver, skydiver, skydiving, mexico, parachuting, parachute, freefall, wingsuit, dropzone, skydive, escuela de paracaidismo, dive,
         tandem, zona de salto,curso de paracaidismo,lanzarse en paracaidasad" >
    <meta name="Robots" content="all" >
    <meta http-equiv="expires" content="0" >


    <!-- OpenGraphs TAGS -->
    <meta property="og:title" content="Skydive Cuautla"/>
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="http://www.skydivecuautla.com/"/>
    <meta property="og:image" content = "{{ asset('img/og_cuautla.jpg') }}"/>
    <meta property="og:site_name" content="Skydive Cuautla"/>
    <meta property="og:description" content="Paracaidismo Cuautla te reta a experimentar este deporte extremo, la más excitante experiencia
        de tu vida, cumplimos y superamos las expectativas que todos tenemos cuando soñamos con volar"/>
    <meta property="og:locale" content="es_LA"/>
    <meta property="og:locale:alternate" content="en_US"/>

    <!-- FONTS -->
    {{-- <link rel='stylesheet' id='Roboto-css' href='http://fonts.googleapis.com/css?family=Roboto:100,300,400,400italic,700'>
    <link rel='stylesheet' id='Patua+One-css' href='http://fonts.googleapis.com/css?family=Patua+One:100,300,400,400italic,700'>
    <link rel="stylesheet" type="text/css" href="plugins/rs-plugin/fonts/font-awesome/css/font-awesome.min.css"> --}}

    <link href="{{ asset('referrals/tandem/css/global.css') }}" rel="stylesheet" title="default">
    <link href="{{ asset('referrals/tandem/css/structure.css') }}" rel="stylesheet" title="default">
    <link href="{{ asset('referrals/tandem/css/be_style.css') }}" rel="stylesheet" title="default">
    <link href="{{ asset('referrals/tandem/css/custom.css') }}" rel="stylesheet" title="default">
    <!-- Revolution Slider -->
    <link href="{{ asset('referrals/tandem/plugins/rs-plugin/css/settings.css') }}" rel="stylesheet" title="default">
    <link href="{{ asset('referrals/tandem/plugins/rs-plugin/css/layers.css') }}" rel="stylesheet" title="default">
    <link href="{{ asset('referrals/tandem/plugins/rs-plugin/css/navigation.css') }}" rel="stylesheet" title="default">


    <link href="{{ asset('css/style-blue.css') }}" rel="stylesheet" title="default">
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    @yield('extra-css')

</head>
<body class="page-parent template-slider color-blue layout-full-width header-empty header-simple subheader-transparent sticky-header sticky-white nice-scroll-on subheader-title-left">

    <header id="header-full-top" class="hidden-xs header-full  hidden-print">
        @yield('tandem-header')
    </header> <!-- header-full -->
    <!-- NAVBAR HEADER -->

    @yield('content')

    <!-- FOOTER -->
    <footer id="footer">
        <p>&copy; 2016
            @yield('footer-data')
            {{ trans('titles.copyrights') }}. <a href="{{ route('avisoPrivacidad') }}">{{ trans('titles.termsAndConditions') }}</a></p>
    </footer>


    <script
            src="https://code.jquery.com/jquery-2.1.4.min.js"
            integrity="sha256-8WqyJLuWKRBVhxXIL1jBDD7SDxU936oZkCnxQbWwJVw="
            crossorigin="anonymous"></script>
    <script type="text/javascript" src="{{ asset('js/jquery-ui/jquery-ui.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/jquery.plugins.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/jquery.jplayer.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/animations/animations.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/scripts.js') }}"></script>

    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/jquery.themepunch.tools.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/jquery.themepunch.revolution.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.video.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.slideanims.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.actions.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.layeranimation.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.kenburn.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.navigation.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.migration.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.parallax.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('referrals/tandem/plugins/rs-plugin/js/extensions/revolution.extension.carousel.min.js') }}"></script>

    <!-- CALLING THE SLIDER -->
    <script>
        /******************************************
            -   PREPARE PLACEHOLDER FOR SLIDER  -
            ******************************************/

        var revapi;
        jQuery(document).ready(function() {
            revapi = jQuery("#rev_slider").revolution({
                sliderType: "standard",
                sliderLayout: "auto",
                delay: 9000,
                navigation: {
                    arrows: {
                        enable: true
                    }
                },
                gridwidth: 1230,
                gridheight: 720
            });
        }); /*ready*/
    </script>

    @yield('extra-js')
</body>

