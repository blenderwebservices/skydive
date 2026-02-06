<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Confirmación</title>
    <style>
        .title-slogan {
            float: center !important;
            max-width: 400px;
            background-color: #347FD6;
            padding: 10px 0 10px 0;
            -webkit-transform: rotate(-2deg);
            -moz-transform: rotate(-2deg);
            -ms-transform: rotate(-2deg);
            -o-transform: rotate(-2deg);
            transform: rotate(-2deg);
            margin-right: 10%;
            margin-left: 10%;
            margin-top: 40px;
            margin-bottom: 80px;
            margin: 0 auto;
        }
        .title-slogan h3 {
            float: center !important;
            text-align: center !important;
            color: #fff;
            padding: 0 10px 0 10px;
            -webkit-transform: rotate(2deg);
            -moz-transform: rotate(2deg);
            -ms-transform: rotate(2deg);
            -o-transform: rotate(2deg);
            transform: rotate(2deg);
        }
        .title-slogan-inverse {
            float: center !important;
            max-width: 400px;
            background-color: #347FD6;
            padding: 10px 0 10px 0;
            -webkit-transform: rotate(2deg);
            -moz-transform: rotate(2deg);
            -ms-transform: rotate(2deg);
            -o-transform: rotate(2deg);
            transform: rotate(2deg);
            margin-right: 10%;
            margin-left: 10%;
            margin-top: 40px;
            margin-bottom: 80px;
            margin: 0 auto;
        }
        .title-slogan-inverse h3 {
            float: center !important;
            text-align: center !important;
            color: #fff;
            padding: 0 10px 0 10px;
            -webkit-transform: rotate(-2deg);
            -moz-transform: rotate(-2deg);
            -ms-transform: rotate(-2deg);
            -o-transform: rotate(-2deg);
            transform: rotate(-2deg);
        }
    </style>
</head>
<body style="font-family: arial,sans-serif;margin:0 auto;max-width: 600px;">
<table>
    <table style="margin:0 auto;border-spacing: 0;border-collapse: collapse;">
        <tbody>
        <tr>
            <td>
                @if($dz_id == 1)
                    <img src="{{ asset('img/logos/cuautla/logo_square_cuautla_white.png') }}" alt="Logo Cuautla" border="0" style="display: block;max-width: 300px;">
                @elseif($dz_id == 2)
                    <img src="{{ asset('img/logos/puebla/logo_square_puebla_white.png') }}" alt="Logo Puebla" border="0" style="display: block;max-width: 300px;">
                @elseif($dz_id == 3)
                    <img src="{{ asset('img/logos/puerto/logo_square_puerto_white.png') }}" alt="logo" border="0" style="display: block;max-width: 300px;">
                @endif
            </td>
        </tr>
        </tbody>
    </table>
    <table style="margin:0 auto;border-spacing: 0;border-collapse: collapse;">
        <tbody>
        <tr>
            <td>
                @if($dz_id == 1)
                    <img src="{{ asset('referrals/tandem/img/mail/header.png') }}" alt="header" border="0" style="display: block;max-width: 600px;">
                @elseif($dz_id == 2)
                    <img src="{{ asset('referrals/tandem/img/mail/puebla.png') }}" alt="header" border="0" style="display: block;max-width: 600px;">
                @elseif($dz_id == 3)
                    <img src="{{ asset('referrals/tandem/img/mail/puerto.png') }}" alt="header" border="0" style="display: block;max-width: 600px;">
                @endif
            </td>
        </tr>
        <tr>
            <td style="color: #D0011B;text-align: center;"><h1>{{ $subject }}</h1></td>
        </tr>
        </tbody>
    </table>
    <table style="border-spacing: 0;border-collapse: collapse;">

        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px;">
                <h3>
                    {{ $bodyMessage }}
                </h3>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan-inverse"><h3>¡Contáctanos!</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin-top: 20px;">
        <tbody style="color:#59a3e8;padding:0 20px 0 20px;font-size: 1.5em">
        @if(false)
        <tr>
            <td><span class="fa fa-phone fa-2x" aria-hidden="true"> </span></td>
            <td>01 800 SKYDIVE <br> +52 (55) 55178529</td>
        </tr>
        <tr>
            <td><span class="fa fa-whatsapp fa-2x"> </span></td>
            <td>(55)4236.4655</td>
        </tr>
        @endif
        <tr>
            <td><span class="fa fa-globe fa-2x"> </span></td>
            <td>
                @if($dz_id==1)
                    <a href="http://www.skydivecuautla.com" class="t-lightblue" style="text-decoration: none">www.skydivecuautla.com</a>
                @elseif($dz_id==2)
                    <a href="http://www.skydivepuebla.com" class="t-lightblue" style="text-decoration: none">www.skydivepuebla.com</a>
                @elseif($dz_id==3)
                    <a href="http://www.skydivepuertoescondido.com" class="t-lightblue" style="text-decoration: none">www.skydivepuertoescondido.com</a>
                @endif
            </td>
        </tr>
        <tr>
            <td><span class="fa fa-envelope fa-2x" aria-hidden="true"> </span></td>
            @if($dz_id==1)
                <td>info@skydivecuautla.com</td>
            @elseif($dz_id==2)
                <td>info@skydivepuebla.com</td>
            @elseif($dz_id==3)
                <td>info@skydivepuertoescondido.com</td>
            @endif
        </tr>
        </tbody>
    </table>
    <table style="margin-top: 30px;">
        <tbody>
        <tr>
            <td style="text-align: center;padding:0 10px 0 10px;">
                <hr style="min-width: 600px;color: #eee; margin: 0 auto;">
                @if($dz_id==1)
                    <a href="https://www.facebook.com/SkydiveCuautla" style="color: #3B5998;"><i><img src="https://en.facebookbrand.com/wp-content/uploads/2016/05/FB-fLogo-Blue-broadcast-2.png" alt="facebook" width="30" height="30"></i></a>
                    <a href="https://www.youtube.com/user/THEskydivecuautla" style="color: #bb0000;"><i><img src="https://www.youtube.com/yt/img/logo_1x.png" alt="youtube"></i></a>
                    <a href="https://www.instagram.com/skydivecuautla/" style="color: #bc2a8d;"><i><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="instagram" width="30" height="30"></i></a>
                @elseif($dz_id==2)
                    <a href="https://www.facebook.com/SkydiveCuautla" style="color: #3B5998;"><i><img src="https://en.facebookbrand.com/wp-content/uploads/2016/05/FB-fLogo-Blue-broadcast-2.png" alt="facebook" width="30" height="30"></i></a>
                    <a href="https://www.youtube.com/user/THEskydivecuautla" style="color: #bb0000;"><i><img src="https://www.youtube.com/yt/img/logo_1x.png" alt="youtube"></i></a>
                    <a href="https://www.instagram.com/skydivecuautla/" style="color: #bc2a8d;"><i><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="instagram" width="30" height="30"></i></a>
                @elseif($dz_id==3)
                    <a href="https://www.facebook.com/SkydiveCuautla" style="color: #3B5998;"><i><img src="https://en.facebookbrand.com/wp-content/uploads/2016/05/FB-fLogo-Blue-broadcast-2.png" alt="facebook" width="30" height="30"></i></a>
                    <a href="https://www.youtube.com/user/THEskydivecuautla" style="color: #bb0000;"><i><img src="https://www.youtube.com/yt/img/logo_1x.png" alt="youtube"></i></a>
                    <a href="https://www.instagram.com/skydivecuautla/" style="color: #bc2a8d;"><i><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="instagram" width="30" height="30"></i></a>
                @endif
                <p style="text-align: center;">¡Síguenos!</p>
                <hr style="min-width: 600px;color: #eee; margin: 0 auto;">
            </td>
        </tr>
        <tr style="text-align: center;">
            <td><a href="{{ route('avisoPrivacidad') }}">Terminos y Condiciones</a></td>
        </tr>
        </tbody>
    </table>

</table>
</body>
</html>
