<header id="header-full-top" class="hidden-xs header-full  hidden-print">
    <div class="container">
        <div class="header-full-title" >
            <h1 class="animated fadeInRight">
                <a href="/">{{ trans('titles.main_1') }} <span> {{ trans('titles.main_2') }}</span>
                </a>
            </h1>
            <a 
                ,=""
                style="background-color:#0099da; border-color:#0099da;font-family: Alien;" 
                class="btn btn-primary btn-flat showPhoneButton" 
                onClick="showPhone()"
                data-leadbox="https://mercadotecniaempresarial.lpages.co/leadbox/14bfa7aa3f72a2%3A94460c789/5865627659010048/" 
                data-leadbox-id="14bfa7aa3f72a2:94460c789"
                >
                Mostrar Numeros Telefonicos
            </a>
            <p class="animated fadeInRight phones" style="font-family: Alien;">
                <phone>01-800<span style="color: #0099da;"> SKYDIVE</span></phone>
                / <a href="tel:+525555178529">+52 (55) 5517<span style="color: #0099da;">.8529</span></a>
            </p>
             <script 
                data-leadbox="14bfa7aa3f72a2:94460c789" 
                data-url="https://mercadotecniaempresarial.lpages.co/leadbox/14bfa7aa3f72a2%3A94460c789/5865627659010048/" 
                data-config="%7B%7D" 
                type="text/javascript" 
                src="https://mercadotecniaempresarial.lpages.co/leadbox-1498487377.js">
                </script>

        </div>
        <nav class="top-nav">
            <ul class="top-nav-social hidden-sm">
                <li><a href="https://twitter.com/skydivecuautla" class="animated fadeIn animation-delay-7 twitter"><i class="fa fa-twitter"></i></a></li>
                <li><a href="https://www.facebook.com/SkydiveCuautla" class="animated fadeIn animation-delay-8 facebook"><i class="fa fa-facebook"></i></a></li>
                <li><a href="https://www.instagram.com/skydivecuautla/" class="animated fadeIn animation-delay-9 instagram"><i class="fa fa-instagram"></i></a></li>
                <li><a href="https://es.foursquare.com/v/skydive-cuautla/4bb141acf964a52084873ce3" class="animated fadeIn animation-delay-9 foursquare"><i class="fa fa-foursquare"></i></a></li>
                <li><a href="https://www.youtube.com/user/THEskydivecuautla" class="animated fadeIn animation-delay-9 youtube"><i class="fa fa-youtube"></i></a></li>
            </ul>

            <ul class="top-nav-social">
                    <li>
                        <a class="animated fadeIn animation-delay-7"> <i class="fa fa-language"></i> </a>
                    </li>
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <li>
                        <a rel="alternate" class="animated fadeIn animation-delay-7" hreflang="{{$localeCode}}" href="{{LaravelLocalization::getLocalizedURL($localeCode) }}">
                            @if($localeCode=="es")
                                <span style="width: 1em" class="flag-icon flag-icon-mx"></span>
                            @else
                                <span style="width: 1em" class="flag-icon flag-icon-us"></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div> <!-- container -->
</header> <!-- header-full -->

<!-- NAVBAR HEADER -->

<nav class="navbar navbar-default navbar-header-full yamm navbar-static-top  hidden-print" role="navigation" id="header">
    <div class="container">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                <span class="sr-only">Toggle navigation</span>
                <p class="uppercase small aligncenter">Menu</p>
            </button>
            <a id="ar-brand" class="navbar-brand hidden-lg hidden-md hidden-sm" href="/">
                {{ trans('titles.main_1') }} <span> {{ trans('titles.main_2') }}</span></a>
            <p class="text-muted hidden-lg hidden-md hidden-sm" style="font-family: Alien">
                <phone>01-800<span style="color: #0099da"> SKYDIVE</span></phone> <br/> <a href="tel:+525555178529">+52(55)55178529</a> </p>
        </div> <!-- navbar-header -->

        <!-- Collect the nav links, forms, and other content for toggling
        <div class="pull-right">
            <a href="javascript:void(0);" class="sb-icon-navbar sb-toggle-right"><i class="fa fa-bars"></i></a>
        </div> -->
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            @include('parts.main.top_menu')
            <div class="hidden-sm hidden-md hidden-lg ">
                <p >
                    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <a rel="alternate" style="text-decoration: none;" class="animated fadeIn animation-delay-7" hreflang="{{$localeCode}}" href="{{LaravelLocalization::getLocalizedURL($localeCode) }}">
                            @if($localeCode=="es")
                                ESP <span style="width: 3em" class="flag-icon flag-icon-mx"></span>
                            @else
                                ENG <span style="width: 3em" class="flag-icon flag-icon-us"></span>
                            @endif
                        </a>
                    @endforeach
                </p>
            </div>
        </div><!-- navbar-collapse -->
    </div><!-- container -->
</nav>
