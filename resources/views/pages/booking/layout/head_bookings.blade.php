<head>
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

    @include('parts.google.analytics_script')


            <!-- CSS -->
    <link href="{{ asset('css/preload.min.css') }}" rel="stylesheet">

    <link href="{{ asset('css/vendors.css') }}" rel="stylesheet">

    <link href="{{ asset('css/flag-icon.min.css') }}" rel="stylesheet" title="default">
    <link href="{{ asset('css/style-blue.css') }}" rel="stylesheet" title="default">
    <link href="{{ asset('css/width-full.min.css') }}" rel="stylesheet" title="default">

    {{-- new estructure --}}
    @yield('extra-css')


    <script src='https://www.google.com/recaptcha/api.js'></script>
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="{{ asset('js/html5shiv.min.js') }}"></script>
    <script src="{{ asset('js/respond.min.js') }}"></script>
    <![endif]-->

</head>
