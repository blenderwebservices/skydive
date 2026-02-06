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
        <tr>
            <td style="color: #D0011B;text-align: center;"><h1>Confirmación de la reservación</h1></td>
        </tr>
        </tbody>
    </table>
    <table style="border-spacing: 0;border-collapse: collapse;">

      <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px;">
                <p>Código de reserva: <strong>{{ $b->code }}</strong></p>
                <p>Fecha de salto: <strong>{{ $b->jump_date->format('d-m-Y').' a las '.\Carbon\Carbon::parse($b->jump_time)->format('H:i:s') }} hrs.</strong></p>

                <p style="color: #D0011B;text-align: center;">(La hora de tu reservación es tu hora de llegada, te recomendamos tomar previsiones, y presentarte 30 minutos antes.)</p>

                <p>A nombre de: <strong>{{ $b->org_name }}</strong> </p>
                <p>Tipo de salto: <strong>{{ $b->getJump()->description }}</strong></p>
                <p>Núm. de personas: <strong>{{ $b->customers->count() }} personas</strong></p>
            </td>
        </tr>
        <tr>
            <td style="padding: 0 20px 0 20px;">
                <h4>Datos del Organizador</h4>
                <p>Nombre Completo: <strong>{{ $b->org_name }}</strong></p>
                <p>Correo Electrónico: <strong>{{ $b->org_email }}</strong></p>
                <p>Teléfono: <strong>{{ $b->org_phone  }}</strong></p>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="background-color: #F8E71C; width: 100%; max-width: 600px;">
        <tbody>
        <tr>
            <td><p style="color: #D0011B;text-align: center;">Indispensable presentar el día del salto original y copia de identificación oficial</p></td>
        </tr>
        </tbody>
    </table>
    <table style="margin:0 auto;margin-top: 30px;border: 1px solid #ddd;border-spacing: 0">
        <thead>
          <tr>
              <th style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">Nombre Completo</th>
              <th style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">Importe</th>
          </tr>
        </thead>
        <tbody>
          @foreach($b->customers as $c)
            <tr>
              <td style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">{{ $c->FullName() }}</td>
              <td style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">$ {{ $c->pivot->has_price }} MXN</td>
            </tr>
          @endforeach
          <tr>
              <th style="border-spacing: 0;border: 1px solid #ddd;padding: 10px;text-align: center">Total de la Reserva</th>
              <td style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">$ {{ $b->getReservationTotal() }} MXN</td>
          </tr>
        </tbody>
    </table>
    <table style="margin:0 auto;margin-top: 30px;margin-bottom: 30px;border: 1px solid #ddd;border-spacing: 0;background-color: #e2e0e0; width: 100%; max-width: 500px;">
        <thead>
        <tr>
            <th style="color:#59a3e8;" colspan="4"><h3>Detalle de Pagos Realizados</h3></th>
        </tr>
        </thead>
        <thead>
        <tr style="text-align: center">
            <th>Fecha</th>
            <th>Refencia</th>
            <th>Tipo de movimiento</th>
            <th colspan="2">Importe</th>
        </tr>
        </thead>
        <tbody style="font-size: 0.8em;">
        @foreach($b->getPayments() as $p)
            <tr style="text-align: center">
                <td>{{ $p->created_at->format('d-M-Y') }}</td>
                <td>{{ $p->transaction_string }}</td>
                <td>{{ $p->type }}</td>
                <td>$ {{ $p->amount }}</td>
                <td>{{ $p->currency }}</td>
            </tr>
        @endforeach
            <tr>
                <td colspan="3" style="text-align: right;font-weight: bold;">Total de Pagos Realizados</td>
                <td style="text-align: left;">$ {{$b->getPaymentsTotal()}} MXN
                </td>
            </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;margin-bottom: 40px;cursor: pointer;">
        <tbody>
        <tr>
            <td style="background-color: #D0011B;padding:0 20px 0 20px;">
              <a href="{{ route('my.booking.code',[$b->code]) }}" style="color: #fff;text-decoration: none;" ><h3>Ir al Panel de Mi Reserva</h3></a>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="background-color: #F8E71C; width: 100%; max-width: 600px;">
        <tbody>
        <tr>
            <td>
                <p style="color: #D0011B;text-align: center;padding:0 20px 0 20px">
                    En caso de haber realizado un depósito o transferencia bancaria,
                    presentar tu ficha de pago el día de tu salto.
                </p>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="background-color: #D0011B; width: 100%; max-width: 600px;margin-top: 10px;">
        <tbody>
        <tr>
            <td>
                <p style="text-align: justify;color:#fff;padding:0 20px 0 20px">
                    Recuerda que si alguno de tus acompañantes se anima a saltar sin tener reservación,
                    pagara el precio regular.
                    El precio de reservación sólo aplica con la ficha de depósito o pago en línea. (Sujeto a Disponibilidad)
                    @if($b->promo_id==1)
                        <br>
                        (No te aplicará beneficio de promoción "Invita Amigos")
                    @endif
                </p></td>
        </tr>
        <tr>
            <td>
                <p style="text-align: justify;color:#fff;padding:0 20px 0 20px">
                    Los depósitos no son reembolsables ni transferibles.
                    @if($b->flag_change_date==true)
                        Podemos hacer modificaciones en
                        cuanto fecha y horario siempre y cuando sea con una anticipación
                        mínima de 48 hrs.
                    @endif
                </p>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan" style=""><h3>Para liquidar tu salto:</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px">

                <p>La hora de tu reservación es tu hora de llegada NO tu hora de salto, te recomendamos llegar al menos con
                30 minutos de anticipacion</p>

                <p>Para la liquidación del pago (en la zona de salto), aceptamos:</p>
                <ul class="">
                    <li>Efectivo</li>
                    <li>Tarjeta de crédito y débito
                        (Visa, Visa Electrón, Master Card y American Express
                        <strong><ins>"sin cargo adicional"</ins></strong>)
                    </li>
                </ul>
                <p style="color: red">
                    Todos los pagos con tarjeta tendrán un cargo de 5% adicional.
                </p>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan-inverse"><h3>Servicios de Video Foto</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td><strong>Video de  mano:</strong></td>
            <td style="padding: 0 20px 0 20px"><strong>$1,000 MXN</strong></td>
        </tr>
        <tr>
            <td><strong>Foto y Video con Camarógrafo Profesional:</strong></td>
            <td style="padding: 0 20px 0 20px"><strong>$1,400 MXN</strong></td>
        </tr>
        <tr>
            <td><strong>Paquete Gold (los dos anteriores):</strong></td>
            <td style="padding: 0 20px 0 20px"><strong>$1,900 MXN</strong></td>
        </tr>
        </tbody>
    </table>
    <table style="margin-top: 10px;margin-bottom:20px;padding: 0 20px 0 20px">
        <tbody>
        <tr>
            <td>
                Entrega sin costo en digital para cualquiera de las tres opciones (editado y musicalizado), en Smartphone, tablet, pc o con costo adicional en USB
            </td>
        </tr>
        </tbody>
    </table>
    <table style="background-color: #F8E71C; width: 100%; max-width: 600px;">
        <tbody>
        <tr>
            <td><p style="color: #D0011B;text-align: center;padding:0 20px 0 20px">Este servicio es opcional, NO está incluido en el precio del salto tándem</p></td>
        </tr>
        </tbody>
    </table>
    <table style="width: 100%; max-width: 600px;margin-top: 30px;">
        <tbody>
        <tr>
            <td style="padding:0 20px 0 20px">
                <h3>¿Tienes una GO PRO?</h3>
                <ul>
                    <li>$500 MXN (pago en efectivo)</li>
                    <li>¡Nosotros la llevamos! por tu seguridad, ningún estudiante puede llevar nada en las manos
                        durante la caída libre, el instructor la llevará por ti.</li>
                    <li>Servicio Individual</li>
                </ul>
                <p>Más información de los servicios multimedia: <a href="https://skydivecuautla.com/primer-salto/multimedia">Click aquí</a></p>
            </td>
            <td><img src="{{ asset('referrals/tandem/img/mail/camera.jpg') }}" alt="camera"></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan"><h3>Restricciones</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding:0 20px 0 20px">
                <p>Se aplican las siguientes restricciones a la hora del salto: <a href="https://skydivecuautla.com/reservaciones/salto-tandem/restricciones">ver aquí</a></p>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan-inverse"><h3>¿Cómo llegar?</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        @if($b->dropzone_id==1)
            <tbody>
            <tr>
                <td style="padding:0 20px 0 20px">
                    <h3><strong>SKYDIVE CUATLA</strong></h3>
                    <p>Carretera Cuautla-Huitzililla, <br> Aeródromo de Cuautla, <br> Huitzililla, Morelos.</p>
                </td>
            </tr>
            <tr>
                <td>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m10!1m3!1d598233.0155566792!2d-98.8943845!3d18.7062753!2m1!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ce66c454310a15%3A0xf47ad91badb2b47c!2sSkydive+Cuautla!5e0!3m2!1ses-419!2smx!4v1486952013460" width="600" height="300" frameborder="0" style="border:0" allowfullscreen></iframe>
                </td>
            </tr>
            </tbody>
        @elseif($b->dropzone_id==2)

            <tbody>
            <tr>
                <td style="padding:0 20px 0 20px">
                    <h3><strong>SKYDIVE PUEBLA</strong></h3>
                    <p>Aerodrómo de Atlixco,<br> Av. 6 Sur de Atlixco, <br> Atlixco, Puebla.</p>
                </td>
            </tr>
            <tr>
                <td>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3775.707119541563!2d-98.44824868528933!3d18.855686063760796!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85cfb3022499e659%3A0x89a92b9cc6cf881c!2sSkydive+Puebla!5e0!3m2!1ses-419!2smx!4v1487111108687" width="600" height="300" frameborder="0" style="border:0" allowfullscreen></iframe>
                </td>
            </tr>
            </tbody>
        @elseif($b->dropzone_id==3)

            <tbody>
            <tr>
                <td style="padding:0 20px 0 20px">
                    <h3><strong>SKYDIVE PUERTO ESCONDIDO</strong></h3>
                    <p> Calle Las Brisas, <br> Playa Zicatela,<br> Puerto Escondido, Oaxaca. </p>
                </td>
            </tr>
            <tr>
                <td>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3838.101639881098!2d-97.05610368532317!3d15.851254449453325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85b8f82bc0b398ff%3A0x425b7a3a4a86af97!2sSkydive+Puerto+Escondido!5e0!3m2!1ses-419!2smx!4v1487111241731" width="600" height="300" frameborder="0" style="border:0" allowfullscreen></iframe>
                </td>
            </tr>
            </tbody>
        @endif

    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan"><h3>Recomendaciones</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td>
                <ul>
                    <li>Llevar ropa cómoda: jeans, pants, playera cuello redondo (no tipo polo), tenis (no zapatos, zapatillas ni botas)</li>
                    <li>No consumir bebidas alcohólicas 1 día antes de tu salto</li>
                    <li>Puedes desayunar o comer como acostumbras ya que el salto no produce vértigo ni mareo</li>
                    <li>Llegar una hora antes de tu hora programada</li>
                </ul>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="background-color: #D0011B; width: 100%; max-width: 600px;margin-top: 10px;">
        <tbody>
        <tr>
            <td>
                <p style="text-align: center;color:#fff;padding:0 20px 0 20px">
                    Los depósitos no son reembolsables ni transferibles.
                    @if($b->flag_change_date==true)
                        Podemos hacer modificaciones en
                        cuanto fecha y horario siempre y cuando sea con una anticipación
                        mínima de 48 hrs.
                    @endif
                </p>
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
          <tr>
            <td><span class="fa fa-phone fa-2x" aria-hidden="true"> </span></td>
              <td>01 800 SKYDIVE <br> +52 (55) 55178529</td>
          </tr>
          <tr>
            <td><span class="fa fa-whatsapp fa-2x"> </span></td>
            <td>(55)4236.4655</td>
          </tr>
          <tr>
            <td><span class="fa fa-globe fa-2x"> </span></td>
            <td>
            @if($b->dropzone_id==1)
                <a href="http://www.skydivecuautla.com" class="t-lightblue" style="text-decoration: none">www.skydivecuautla.com</a>
            @elseif($b->dropzone_id==2)
                <a href="http://www.skydivepuebla.com" class="t-lightblue" style="text-decoration: none">www.skydivepuebla.com</a>
            @elseif($b->dropzone_id==3)
                <a href="http://www.skydivepuertoescondido.com" class="t-lightblue" style="text-decoration: none">www.skydivepuertoescondido.com</a>
            @endif
            </td>
        </tr>
        <tr>
            <td><span class="fa fa-envelope fa-2x" aria-hidden="true"> </span></td>
            @if($b->dropzone_id==1)
                <td>info@skydivecuautla.com</td>
            @elseif($b->dropzone_id==2)
                <td>info@skydivepuebla.com</td>
            @elseif($b->dropzone_id==3)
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
                @if($b->dropzone_id==1)
                    <a href="https://www.facebook.com/SkydiveCuautla" style="color: #3B5998;"><i><img src="https://en.facebookbrand.com/wp-content/uploads/2016/05/FB-fLogo-Blue-broadcast-2.png" alt="facebook" width="30" height="30"></i></a>
                    <a href="https://www.youtube.com/user/THEskydivecuautla" style="color: #bb0000;"><i><img src="https://www.youtube.com/yt/img/logo_1x.png" alt="youtube"></i></a>
                    <a href="https://www.instagram.com/skydivecuautla/" style="color: #bc2a8d;"><i><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="instagram" width="30" height="30"></i></a>
                @elseif($b->dropzone_id==2)
                    <a href="https://www.facebook.com/SkydiveCuautla" style="color: #3B5998;"><i><img src="https://en.facebookbrand.com/wp-content/uploads/2016/05/FB-fLogo-Blue-broadcast-2.png" alt="facebook" width="30" height="30"></i></a>
                    <a href="https://www.youtube.com/user/THEskydivecuautla" style="color: #bb0000;"><i><img src="https://www.youtube.com/yt/img/logo_1x.png" alt="youtube"></i></a>
                    <a href="https://www.instagram.com/skydivecuautla/" style="color: #bc2a8d;"><i><img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="instagram" width="30" height="30"></i></a>
                @elseif($b->dropzone_id==3)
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
