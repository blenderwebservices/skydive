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
                    <!--<img src="{{ asset('img/promos/puebla/promo_all_day_ticket_2017_05_01.PNG') }}" alt="header" border="0" style="display: block;max-width: 600px;">-->
                @elseif($b->dropzone->id == 3)
                    <img src="{{ asset('referrals/tandem/img/mail/puerto.png') }}" alt="header" border="0" style="display: block;max-width: 600px;">
                @endif
            </td>
        </tr>
        <tr>
            <td style="color: #D0011B;text-align: center;"><h1>¡Vive una caída libre espectacular!</h1></td>
        </tr>
        </tbody>
    </table>

    <table style="margin:0 auto;border-spacing: 0;border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="text-align: center;"><h3>¡El mejor y más grande avión que existe para saltar en paracaídas!</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="background-color: rgba(214, 60, 60, 0.8); color:white; width: 100%; max-width: 600px;">
        <tbody>
        <tr>
            <td>
                <p style="text-align: justify;">
                    Gracias por elegirnos, para que tu registro quede asegurado, solicitamos <strong> un anticipo de $ 1,000.00 por persona </strong>; en caso de registrar un grupo tu pago puede ser en una sola exhibición.
                </p>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="border-spacing: 0;border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px;">
                <p>Código de reserva: <strong>{{ $b->code }}</strong></p>
                <p>Fecha de salto: <strong>{{ $b->jump_date->format('d-m-Y').' a las '.\Carbon\Carbon::parse($b->jump_time)->format('H:i:s') }} hrs.</strong></p>
                <p style="color: #D0011B;text-align: center;">(Favor de presentarse 30 minutos antes)</p>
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
            <td><p style="color: #D0011B;text-align: center;">Indispensable presentar el día del salto original y copia de identificación oficial y comprobante de pago en físico o electrónico.</p></td>
        </tr>
        <tr>
            <td><p style="color: #D0011B;text-align: center;">Por favor, responde a este correo anexando tu ficha de depósito.</p></td>
        </tr>

        </tbody>
    </table>
    <table style="margin:0 auto;margin-top: 30px;border: 1px solid #ddd;border-spacing: 0;width: 100%;">
        <thead>
        <tr>
            <th style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">Nombre Completo</th>
            <th style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">&nbsp;</th>
            <th style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">Importe</th>
        </tr>
        </thead>
        <tbody>
        @foreach($b->customers as $c)
            <tr>
                <td style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">
                    {{ $c->first_name.' '.$c->last_name }}
                </td>
                <td style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">
                    @if($c->pivot->clave_promo!=null)
                        @if($c->pivot->clave_promo!="0")
                            @if(\App\Offer::find($c->pivot->clave_promo)!=null)
                                {{ \App\Offer::find($c->pivot->clave_promo)->description }}
                                <br>
                                {{ \App\Offer::find($c->pivot->clave_promo)->type }}
                            @else
                                {{ $c->pivot->clave_promo }}
                            @endif
                        @else
                            &nbsp;
                        @endif
                    @else
                        &nbsp;
                    @endif
                </td>
                <td style="border-spacing: 0;border: 1px solid #ddd;padding: 10px"> $
                    @if($c->pivot->has_price!=null)
                        {{ $c->pivot->has_price }}
                    @else
                        {{ $b->getJump()->desired_price }}
                    @endif
                    MXN
                </td>
            </tr>
        @endforeach
        <tr>
            <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px;text-align: center">Total de la Reserva</th>
            <th style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">$ {{ $b->getReservationTotal() }} MXN</th>
        </tr>
        </tbody>
    </table>

    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan" style=""><h3>Favor de realizar tu depósito:</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px">
                <li>
                    @if(\Carbon\Carbon::now()->diffInDays($b->jump_date) >= 3)
                        Dentro de las siguientes 48 Horas para respetar el precio de reservación.
                    @else
                        Lo más pronto posible para respetar el precio de reservación.
                    @endif
                </li>
                <li>
                    Si tu grupo reduce el número de integrantes puede alterar el precio del salto (aplica en grupos mayores a 4 personas en Salto Tándem Premium a 17mil pies).
                </li>
                <p style="color: red">
                    Evita la cancelación de tu reservación depositando lo antes posible. Si llegaras a tener cambios en tu reservación (horario, fecha o número de personas), llama a nuestra oficina para revisar disponibilidad con mínimo 48 hrs de anticipación.
                </p>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan" style=""><h3>Te recordamos que tienes 3 formas de realizar el pago:</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px">
                <p>Deposito en efectivo o transferencias Bancomer:</p>
                <ul>
                    <li>01-9237-3750</li>
                    <li>BBVA Bancomer</li>
                    <li>A Nombre de: "Centro Deportivo de Paracaidismo Cuautla A.C."</li>
                    <li>Después de realizar el depósito deberás enviar la imagen
                        (escáner o foto) lo más legible posible y mandarla a:
                        "<a href="mailto:{{$b->seller->email}}">{{$b->seller->email}}</a>"</li>
                </ul>

                <p>Transferencia Bancaria si tu Banco <span style="color: red;">NO</span> es Bancomer:</p>

                <ul>
                    <li>01-2180-0019-2373-7503</li>
                    <li>BBVA Bancomer</li>
                    <li>A Nombre de: "Centro Deportivo de Paracaidismo Cuautla A.C."</li>
                    <li>En el Campo de referencia favor de poner tu nombre y nuestro correo en la casilla del correo de terceros.</li>
                    <li>Después de realizar la transferencia te pedimos envíes la confirmación a:
                        "<a href="mailto:{{$b->seller->email}}">{{$b->seller->email}}</a>"</li>
                </ul>

                <p>Pago en línea con Tarjeta de Crédito (MasterCard, Visa o American Express):</p>

                <ul>
                    <li><a href="https://reservaparacaidismo.com/mi-reserva/{{ $b->code }}/pagos">Ir al pago en línea.</a></li>
                </ul>
                <p style="color: red;">
                    En cuanto tu correo con el comprobante de pago sea recibido y revisado te enviaremos la confirmación (24 horas para depósito, 48 horas para transferencia), además del mapa para llegar a nuestras instalaciones.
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
                <p>Te esperamos 30 minutos antes de la hora de tu reservación.</p>
                <p>Para la liquidación del pago (en la zona de salto), aceptamos:</p>
                <ul class="">
                    <li>
                        Efectivo
                    </li>
                    <li>
                        Tarjeta de crédito y débito (Visa, Visa Electrón, Master Card y American Express)*
                    </li>
                </ul>
                <p style="color: red">
                    Todos los pagos con tarjeta tendrán un cargo de 5% adicional.
                </p>
                <p style="color: red">
                    Los depósitos no son reembolsables, podemos hacer modificaciones en cuanto a la fecha y horario siempre y cuando sea con una anticipación mínima de 48 horas. En el único caso que podemos reembolsar los depósitos es debido a una cancelación por nuestra parte (cuestiones climatológicas que impidan los vuelos o alguna situación con nuestros aviones).
                </p>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan" style=""><h3>Recomendaciones:</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px">
                <p>Para que disfrutes más tu salto, te recomendamos:</p>
                <ul class="">
                    <li>Llevar ropa cómoda o ropa deportiva, tenis o sandalias con broche.</li>
                    <li>No consumir bebidas alcohólicas 8 horas antes de tu salto.</li>
                    <li>Puedes desayunar o comer como acostumbras ya que el salto no produce vértigo ni mareo.</li>
                </ul>
                <p  style="color: red">
                    Si alguno de tus acompañantes quiere saltar sin tener reservación pagará el precio sin reservación:
                <br>
                    Tandem 17,000 pies SNM en $3,200
                <br>
                    T-Jump 13,000 pies SNM en $2,200
                <br>
                    Ambos sujetos a disponibilidad.
                </p>
            </td>
        </tr>
        </tbody>
    </table>

    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan" style=""><h3>Restricciones:</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px">
                <p>
                Se aplican las siguientes restricciones a la hora del salto:
                </p>
                <ul>
                    <li>Los lugares se asignaran conforme a tu llegada y la disponibilidad en el avión.</li>
                    <li>El salto es individual, si vienes con amigos no siempre podrán ir en el mismo vuelo.</li>
                    <li>Durante la caída libre por tu seguridad se prohíbe llevar cualquier objeto en tus manos, solamente el instructor podrá hacerlo.</li>
                    <li><strong>Peso Máximo para respetar precio de reservación 90 kg.*</strong></li>
                    <li>Salud:</li>
                    <ul>
                        <li>Problemas de cuello o espalda.</li>
                        <li>Gripa</li>
                        <li>Problemas de hipertensión.</li>
                        <li>Problemas del corazón.</li>
                        <li>Fracturas recientes.</li>
                        <li>No ingerir bebidas alcohólicas antes del salto.</li>
                    </ul>
                    <li>No es permitido el acceso con alimentos o bebidas de cualquier tipo.</li>
                    <li>Prohibido el acceso con mascotas</li>
                </ul>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="background-color: rgba(255, 50, 0, 0.47); color:white; width: 100%; max-width: 600px;">
        <tbody>
        <tr>
            <td>
                <p style="text-align: justify;">
                    * En caso de exceder los 90 kg, en salto T-Jump (13,000 pies SNM) el tabulador de precio se modificará en automático a $1,850 más el costo adicional por peso extra (éste se determinará en la zona de salto, una vez que tu instructor te evalúa y pesa). En salto tándem Premium (17,000 pies SNM) solo se aplicará el costo adicional por peso extra.  Si rebasas los 105 kg no podrás realizar la actividad por cuestiones de seguridad.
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
    <table style="margin: 0 auto;margin-top:30px; text-align: center;">
        <tbody style="padding:0 20px 0 20px;font-size: 1.5em">
        <tr>
            <td>Nuestras Zonas de Salto en México son:</td>
        </tr>
        <tr>
            <td style="color: #59a3e8"><a href="https://www.skydivecuautla.com">Skydive Cuaulta</a></td>
        </tr>
        <tr>
            <td style="color: #e83e44"><a href="http://www.skydivepuebla.com">Skydive Puebla</a> </td>
        </tr>
        <tr>
            <td style="color: #e89940"><a href="http://www.skydivepuertoescondido.com">Skydive Puerto Escondido</a></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px; text-align: center;">
        <tbody style="color:#59a3e8;padding:0 20px 0 20px;font-size: 1.5em">
        <tr>
            @if($b->dropzone_id==1)
                <td>+52(55)5517.8529</td>
            @elseif($b->dropzone_id==2)
                <td>+52(244) 445.1096</td>
            @elseif($b->dropzone_id==3)
                <td>+52(55)5517.8529</td>
            @endif
            <td>01-800-SKYDIVE</td>
        </tr>
        <tr>
            <td>Whatsapp</td>
            @if($b->dropzone_id==1)
                <td>+52(55)4236.4655</td>
            @elseif($b->dropzone_id==2)
                <td>+52(55)3448.9178</td>
            @elseif($b->dropzone_id==3)
                <td>+52(55)4236.4655</td>
            @endif
        </tr>
        <tr>
            <td colspan="2">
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
            <td colspan="2">
            @if($b->dropzone_id==1)
                <a href="mailto:info@skydivecuautla.com">info@skydivecuautla.com</a>
            @elseif($b->dropzone_id==2)
                <a href="info@skydivepuebla.com">info@skydivepuebla.com</a>
            @elseif($b->dropzone_id==3)
                <a href="info@skydivepuertoescondido.com">info@skydivepuertoescondido.com</a>
            @endif
            </td>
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
            <td><a href="{{ route('avisoPrivacidad') }}">Términos y Condiciones</a></td>
        </tr>
        </tbody>
    </table>

</table>
</body>
</html>
