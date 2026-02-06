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
                @if($b->dropzone->id == 1)
                    <img src="{{ asset('img/logos/cuautla/logo_square_cuautla_white.png') }}" alt="Logo Cuautla" border="0" style="display: block;max-width: 300px;">
                @elseif($b->dropzone->id == 2)
                    <img src="{{ asset('img/logos/puebla/logo_square_puebla_white.png') }}" alt="Logo Puebla" border="0" style="display: block;max-width: 300px;">
                @elseif($b->dropzone->id == 3)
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
                @if($b->dropzone->id == 1)
                    <img src="{{ asset('referrals/tandem/img/mail/header.png') }}" alt="header" border="0" style="display: block;max-width: 600px;">
                @elseif($b->dropzone->id == 2)
                    <img src="{{ asset('referrals/tandem/img/mail/puebla.png') }}" alt="header" border="0" style="display: block;max-width: 600px;">
                @elseif($b->dropzone->id == 3)
                    <img src="{{ asset('referrals/tandem/img/mail/puerto.png') }}" alt="header" border="0" style="display: block;max-width: 600px;">
                @endif
            </td>
        </tr>
        </tbody>
    </table>


    <table style="background-color: rgba(139, 137, 133, 0.47); width: 100%; max-width: 600px;">
        <tbody>
        <tr>
            <td>
                <p style="text-align: justify;">
                    ¡Hola {{ $b->org_name }}! Gracias por ser parte de nuestro Club, para que tu registro quede asegurado,
                    nos solicitaste pagar un <strong>anticipo</strong> de
                    $ {{ $amount }} MXN. a través de cualquier tienda OXXO.
                </p>
                <p style="text-align: justify;">Código de reserva: <strong>{{ $b->code }}</strong></p>
                <p style="text-align: justify;">A nombre de: <strong>{{ $b->org_name }}</strong></p>
                <p style="text-align: justify;">Cantidad de Personas: <strong>{{ $b->customers->count() }}</strong></p>
                <p style="text-align: justify;">
                    Por favor ve al siguiente enlace para imprimir tu ficha de Oxxo
                </p>
                <p style="text-align: justify;">
                    <a href="{{ $link }}">Click aquí</a>
                </p>
                <p style="text-align: justify; font-weight: bold">

                    Una vez que hayas realizado tu depósito, anota tu código de reserva "<strong>{{ $b->code }}</strong>" en tu ficha de oxxo, tomale una foto y
                    envíala al siguiente correo:
                    '<a href="mailto:{{$b->seller->email }}">{{$b->seller->email }}</a>'.
                </p>
                <h3 style="color: red">Es INDISPENSABLE presentar tu ficha y comprobante de pago de OXXO en la zona de salto</h3>
            </td>
        </tr>
        </tbody>
    </table>

</table>
</body>
</html>
