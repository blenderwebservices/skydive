<!DOCTYPE html>
<html lang="es" xmlns:fb="http://ogp.me/ns/fb#" prefix="og: http://ogp.me/ns#">

@include('parts.main.head')

<!-- Preloader --
<div id="preloader">
    <div id="status">&nbsp;</div>
</div> -->

<body>
<script>
    window.fbAsyncInit = function() {
        FB.init({
            appId      : '857260997706663',
            xfbml      : true,
            version    : 'v2.6'
        });
    };

    (function(d, s, id){
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) {return;}
        js = d.createElement(s); js.id = id;
        js.src = "//connect.facebook.net/en_US/sdk.js";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
</script>


<div id="sb-site">
    <div class="boxed">

        <header id="header-full-top" class="hidden-xs header-full  hidden-print">
            <div class="container">
                <div class="header-full-title" >
                    <h1 class="animated fadeInRight">
                        <a href="#">Centro Deportivo de Paracaidismo Cuautla A.C. </a>
                        <!--<a href="#">{{ trans('titles.main_1') }} <span> {{ trans('titles.main_2') }}</span>
                        </a>-->
                    </h1>
                    <p class="animated fadeInRight" style="font-family: Alien">
                        <phone>01-800<span style="color: #0099da;"> SKYDIVE</span></phone>
                        / <a href="tel:+525555178529">+52 (55) 5517<span style="color: #0099da;">.8529</span></a>
                    </p>
                </div>

            </div> <!-- container -->
        </header> <!-- header-full -->

        <!-- NAVBAR HEADER -->

        <nav class="navbar navbar-default navbar-header-full yamm navbar-static-top  hidden-print" role="navigation" id="header" style="min-height: 0;">
            <div class="container">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <a id="ar-brand" class="navbar-brand hidden-lg hidden-md hidden-sm" href="/">
                         <span> </span></a>
                    <p class="text-muted hidden-lg hidden-md hidden-sm" style="font-family: Alien">
                        <phone>01-800<span style="color: #0099da"> SKYDIVE</span></phone> <br/> <a href="tel:+525555178529">+52(55)55178529</a> </p>
                </div> <!-- navbar-header -->

            </div><!-- container -->
        </nav>

                <!-- CONTENT -->
        <section class="content">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div id="flashMessage" class="flash-message">
                @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                    @if(Session::has('alert-' . $msg))

                        <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                    @endif
                @endforeach
            </div> <!-- end .flash-message -->
            @yield('content')
        </section>

                <!-- FOOTER -->

        <footer id="footer">
            <p>&copy; 2016
                @yield('footer-data')

                {{ trans('titles.copyrights') }}.
                <a href="{{ route('avisoPrivacidad') }}">
                    {{ trans('titles.termsAndConditions') }}
                </a>
            </p>
        </footer>
    </div> <!-- boxed -->
</div> <!-- sb-site -->

<!-- Scripts -->
<script src="{{ asset('js/vendors.js') }}"></script>

<!-- Syntaxhighlighter -->
<script src="{{ asset('js/syntaxhighlighter/shCore.js') }}"></script>
<script src="{{ asset('js/syntaxhighlighter/shBrushXml.js') }}"></script>
<script src="{{ asset('js/syntaxhighlighter/shBrushJScript.js') }}"></script>

<script src="{{ asset('js/app.min.js') }}"></script>
<script src="{{ asset('js/index.min.js') }}"></script>

<style>

    footer {
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        padding: 1rem;
        text-align: center;
    }
</style>

@yield('customscripts')

</body>

</html>
