<!DOCTYPE html>
<html lang="es" xmlns:fb="http://ogp.me/ns/fb#" prefix="og: http://ogp.me/ns#">

@include('parts.main.head')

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

        @include('parts.main.header')

                <!-- CONTENT -->
        @yield('content')

                <!-- FOOTER -->
        @include('parts.main.footer')
    </div> <!-- boxed -->
</div> <!-- sb-site -->

<!-- PAGE SCRIPTS -->
@include('parts.main.scripts')
@yield('customscripts')

<script type="text/javascript">
/* <![CDATA[ */
var google_conversion_id = 944342398;
var google_custom_params = window.google_tag_params;
var google_remarketing_only = true;
/* ]]> */
</script>
<script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
</script>
<noscript>
<div style="display:inline;">
<img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/944342398/?guid=ON&amp;script=0"/>
</div>
</noscript>

</body>

</html>
