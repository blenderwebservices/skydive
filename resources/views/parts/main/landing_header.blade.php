<header id="header-full-top" class="hidden-xs header-full">
    <div class="container">
        <div class="header-full-title" >
            <h1 class="animated fadeInRight">
                <a href="/">{{ trans('titles.main_1') }} <span> {{ trans('titles.main_2') }}</span>
                </a>
            </h1>
            <p class="animated fadeInRight" style="font-family: Alien">
                <phone>01-800<span style="color: #0099da;"> SKYDIVE</span></phone>
                / <a href="tel:+525555178529">+52 (55) 5517<span style="color: #0099da;">.8529</span></a>
            </p>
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
