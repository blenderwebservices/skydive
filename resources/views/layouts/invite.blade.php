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
        <section class="content">
            @if (isset($errors))
                @if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
            <div class="flash-message">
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
                {{ trans('titles.copyrights') }}. <a href="{{ route('avisoPrivacidad') }}">{{ trans('titles.termsAndConditions') }}</a></p>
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
