<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    @yield('meta-tags')
    
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" />
    <link rel="alternate" hreflang="en" href="http://www.skydivecuautla.com/en">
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
    <meta property="og:description" content="Aprovecha hoy mismo nuestra promoción y salta cuando quieras hasta por $1,000 pesos, ¡LLAMA YA! 5555178529. La zona número 1 de México, instructores y equipos certificados, la mayor altura y el mejor ambiente"/>
    <meta property="og:locale" content="es_LA"/>
    <meta property="og:locale:alternate" content="en_US"/>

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

    <!-- Facebook Pixel Code -->
    <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
                n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
                document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '251785488518536'); // Insert your pixel ID here.
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
                   src="https://www.facebook.com/tr?id=251785488518536&ev=PageView&noscript=1"
        /></noscript>
    <!-- End Facebook Pixel Code -->

    <style>
        .phones {
            display: none;
        }

        .showPhoneButton {
            background-color:#0099da; 
            border-color:#0099da;
            font-family: Alien;
        }

        .orange {
            background-color:#e95424; 
            border-color:#e95424;
        }

        .orange:hover {
            background-color:#e95424; 
            border-color:#e95424;
        }

    </style>
    <script>
        function showPhone(){
            var els = document.getElementsByClassName('phones');
            for(var i=0; i < els.length; i++ ){
                els[i].style.display = 'inline';
            }
            
            var btns = document.getElementsByClassName('showPhoneButton');
            for(var j=0; j < btns.length; j++ ){
                btns[j].style.display = 'none';
            }
        };
    </script>


<!-- Begin Inspectlet Embed Code -->
<script type="text/javascript" id="inspectletjs">
(function() {
window.__insp = window.__insp || [];
__insp.push(['wid', 1996847476]);
function ldinsp(){ if(typeof window.__inspld != "undefined") return; window.__inspld = 1; var insp = document.createElement('script'); insp.type = 'text/javascript'; insp.async = true; insp.id = "inspsync"; insp.src = ('https:' == document.location.protocol ? 'https' : 'http') + '://cdn.inspectlet.com/inspectlet.js?wid=1996847476&r=' + Math.floor(new Date().getTime()/3600000); var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(insp, x); };
setTimeout(ldinsp, 500); document.readyState != "complete" ? (window.attachEvent ? window.attachEvent('onload', ldinsp) : window.addEventListener('load', ldinsp, false)) : ldinsp();
})();
</script>
<!-- End Inspectlet Embed Code -->
</head>
