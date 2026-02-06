<div style="display:none">{{ \Carbon\Carbon::setLocale('es') }}</div>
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
            <td style="color: #D0011B;text-align: center;"><h1>¡Tu reservación ha sido confirmada!</h1></td>
        </tr>
        </tbody>
    </table>

    <table style="margin:0 auto;border-spacing: 0;border-collapse: collapse;">
        <tbody>
        <tr>
            <td style="text-align: center;"><h3>¡Hemos verificado tu pago y ya está todo listo para que vivas la experiencia!</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="background-color: rgba(139, 137, 133, 0.47); width: 100%; max-width: 600px;">
        <tbody>
        <tr>
            <td>
                <p style="text-align: justify;">
                    Estás a punto de vivir esta aventura en la única empresa certificada en México para realizar paracaidismo: Grupo Centro Deportivo de Paracaidismo A.C. (Skydive Cuautla / Skydive Puebla / Skydive Puerto Escondido).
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
                <p style="color: #D0011B;text-align: center;">
                    (Favor de presentarse 30 minutos antes)
                </p>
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
            <td><p style="color: #D0011B;text-align: center;">Indispensable presentar el día del salto original y copia de identificación oficial.</p></td>
        </tr>
        <tr>
            <td><p style="color: #D0011B;text-align: center;">Te recomendamos llegar 30 minutos antes de la hora programada de tu salto para agilizar el registro y comiences a integrarte a la acción.</p></td>
        </tr>

        </tbody>
    </table>

    <table style="margin:0 auto;margin-top: 30px;border: 1px solid #ddd;border-spacing: 0;width: 100%;">
        <thead>
        <tr>
            <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">Nombre Completo</th>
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
            <td class="title-slogan" style=""><h3>Detalles de Pago:</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin:0 auto;margin-top: 30px;border: 1px solid #ddd;border-spacing: 0;width: 100%;">
        <thead>
        <tr>
            <th>Fecha</th>
            <th>Referencia</th>
            <th>Tipo de Movimiento</th>
            <th>Importe</th>
        </tr>
        </thead>
        <tbody>
        @foreach($ps as $p)
            <tr>
                <td>{{ \Carbon\Carbon::parse($p->created_at)->format('l d-M-y')}}</td>
                <td>{{ $p->transaction_string }}</td>
                <td>{{ $p->type }}</td>
                <td>$ {{ $p->amount }} {{ $p->currency }}</td>
            </tr>
        @endforeach
        <tr>
            @if(count($b->getReceiptTaxesDiff()) == 0)
            <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px;text-align: center">Total Pagos</th>
            @else
            <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px;text-align: center">SubTotal</th>
            @endif
            <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">$ {{ $b->getPaymentsTotal() }} MXN</th>
        </tr>
        @if(count($b->getReceiptTaxesDiff()) > 0)
            @foreach ($b->getReceiptTaxesDiff() as $taxes)
                <tr style="font-size: .8em">
                    <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px;text-align: center">{{ $taxes->concept }}</th>
                    <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">$ {{ $taxes->amount }} MXN</th>
                </tr>
            @endforeach
            <tr>
                <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px;text-align: center">Total de Pagos Realizados</th>
                <th colspan="2" style="border-spacing: 0;border: 1px solid #ddd;padding: 10px">$ {{$b->getPaymentsTotalReceipt()}} MXN</th>
            </tr>
        @endif
        </tbody>
    </table>

    <table style="background-color: rgba(61, 57, 57, 0.21); width: 100%; max-width: 600px;">
        <tbody>
        <tr>
            <td>
                <p style="text-align: justify;">
                    Recuerda llevar tu ficha de depósito o impresión de tu comprobante de transferencia el día de tu salto, ya que es tu comprobante de pago y es indispensable lo presentes a la hora del registro, en caso contrario deberás pagar el importe completo del salto.
                </p>
                <p style="color: #D0011B;text-align: justify;">
                    Si alguno de tus acompañantes quiere saltar sin tener reservación solo estará disponible el Tándem Premium, actualmente de $3,200.00 a 17 mil pies snm. El precio de reservación solo aplica con comprobante de pago. Sujeto a disponibilidad.
                </p>

                <p style="color: #D0011B;text-align: justify;">
                    La experiencia T-JUMP solo está disponible con reservación y tiene cupo limitado. Si alguno de tus acompañantes quiere saltar sin tener reservación solo estará disponible el Tándem Premium, actualmente de $3,200.00 a 17 mil pies snm.
                </p>
                <p style="color: #D0011B;text-align: justify;">
                    Los depósitos no son reembolsables, podemos hacer modificaciones en cuanto a la fecha y horario siempre y cuando sea con una anticipación mínima de 48 horas. En el único caso que podemos reembolsar los depósitos es debido a una cancelación por nuestra parte.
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
                <p>Te esperamos 30 minutos antes de la hora de tu reservación</p>
                <p>Para la liquidación del pago (en la zona de salto), aceptamos:</p>
                <ul class="">
                    <li>Efectivo.</li>
                    <li>
                        Tarjetas de crédito y débito; Visa, Visa Electron, Master Card y American Express.
                    </li>
                </ul>
                <p style="color: red">
                    Todos los pagos con tarjeta tendrán un cargo de 5% adicional.
                </p>
                <p style="color: red">
                    Los depósitos no son reembolsables, podemos hacer modificaciones en cuanto a la fecha y horario siempre y cuando sea con una anticipación mínima de 48 horas. En el único caso que podemos reembolsar los depósitos es debido a una cancelación por nuestra parte.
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
                <ul>
                    <li>Llevar ropa cómoda, jeans, pants playera cuello redondo(no tipo polo) tenis (no zapatos, zapatillas ni botas)</li>
                    <li>No consumir bebidas alcohólicas 1 día antes de tu salto</li>
                    <li>Puedes desayunar o comer como acostumbras ya que el salto no produce vértigo ni mareo.</li>
                    <li>Llegar 30 minutos antes de tu hora programada.</li>
                </ul>
            </td>
        </tr>
        </tbody>
    </table>

    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan" style=""><h3>¿Cuanto dura la actividad?</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px">
                <p>
                    La hora de tu reservación es tu horario de llegada,
                    no la hora de salto. La duración aproximada de la actividad es de 2 a 3 horas desde tu llegada al club.
                </p>
                <p>
                    El paracaidismo está sujeto a condiciones climatológicas y de espacio aéreo controlado,
                    se sugiere disponer de hasta 6 horas de estadía en el club.
                </p>
            </td>
        </tr>
        </tbody>
    </table>

    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan" style=""><h3>Servicios Multimedia:</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px">
                <h3>Video de Mano:</h3>
                <ul>
                    @if($b->dropzone->id==3)
                        <li>$1,100.00</li>
                    @else
                        <li>$1,000.00</li>
                    @endif
                    <li>Un video de aproximadamente 5 min desde el momento de tu preparación hasta el momento de tu aterrizaje, con hermosas tomas de tu vuelo sobre la zona ya con tu paracaídas abierto.</li>
                    <li>5 min de grabación desde el momento de tu preparación hasta el momento del aterrizaje.</li>
                    <li>Servicio Individual.</li>
                </ul>
                <h3>Foto y video - Camarógrafo Profesional:</h3>
                <ul class="">
                    @if($b->dropzone->id==3)
                        <li>$1,600.00</li>
                    @else
                        <li>$1,400.00</li>
                    @endif
                    <li>60 fotos aproximadamente.</li>
                    <li>5 min de grabación desde el momento de tu preparación hasta el momento del aterrizaje.</li>
                    <li>Servicio Individual.</li>
                    <li>Sujeto a disponibilidad en salto T-Jump.</li>
                </ul>
                <h3>Servicio Gold (Los dos anteriores):</h3>
                <ul>
                @if($b->dropzone->id==3)
                        <li>$2,200.00</li>
                    @else
                        <li>$1,900.00</li>
                    @endif
                    <li>Combinación de ambas tomas (video de mano y del camarógrafo) en un solo video, además de las fotos que te tomará en camarógrafo.</li>
                    <li>Servicio Individual.</li>
                    <li>Sujeto a disponibilidad en salto T-Jump.</li>
                </ul>
                <p>
                    Entrega sin costo en digital para cualquiera de las tres opciones (editado y musicalizado), en Smartphone, tablet, pc o con costo adicional en USB
                </p>
                <p style="color:red;">
                    Este servicio es opcional y el costo es aparte del precio del salto tandem.
                </p>
                <h3>¿Tienes tu GO PRO?</h3>
                <ul>
                    <li>$ 500.00 pesos. (Solo pago en efectivo)</li>
                    <li>La podemos llevar, Por seguridad ningún estudiante puede llevar nada en las manos durante la caída libre, el instructor la puede llevar por ti.</li>
                    <li>Servicio Individual.</li>
                </ul>
            </td>
        </tr>
        </tbody>
    </table>


    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td class="title-slogan" style=""><h3>Descarga Nuestra App</h3></td>
        </tr>
        <tr>
            <td style="padding: 0 20px 0 20px">
                <p>Para acceder usa:</p>
                <ul class="">
                    <li>Usuario: <strong>{{ $b->org_phone  }}</strong></li>
                    <li>Contraseña: <strong>{{ $b->code  }}</strong></li>
                </ul>
            </td>
        </tr>
        <tr>
            <td class="app-download-button">
                <a href="https://itunes.apple.com/mx/app/skydive-en-mexico/id1459576315?mt=8" style="display:inline-block;overflow:hidden;background:url(https://linkmaker.itunes.apple.com/en-us/badge-lrg.svg?releaseDate=2019-04-17&kind=iossoftware&bubble=ios_apps) no-repeat;width:135px;height:40px;"></a>
            </td>
            <td class="app-download-button">
                <a href='https://play.google.com/store/apps/details?id=com.skydive.enmexico&pcampaignid=MKT-Other-global-all-co-prtnr-py-PartBadge-Mar2515-1'><img alt='Disponible en Google Play' src='https://play.google.com/intl/en_us/badges/images/generic/es-419_badge_web_generic.png'/></a>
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
                    <li><strong>Los lugares se asignaran conforme a tu llegada y la disponibilidad en el avión.</strong></li>
                    <li>El salto es individual, si vienes con amigos no siempre podrán ir en el mismo vuelo.</li>
                    <li>Durante la caída libre por tu seguridad se prohíbe llevar cualquier objeto en tus manos, solamente el instructor podrá hacerlo.</li>
                    <li>Peso Máximo para respetar precio de reservación 90 kg.</li>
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
                </ul>
            </td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:30px;">
        <tbody>
        <tr>
            <td class="title-slogan" style="background-color: #d62e2e"><h3>¿Cómo llegar?</h3></td>
        </tr>
        </tbody>
    </table>
    <table style="margin: 0 auto;margin-top:20px;">
        <tbody>
        <tr>
            <td style="padding: 0 20px 0 20px; text-align: center">
                @if($b->dropzone->id == 1)
                    <h4>Skydive Cuautla</h4>
                    <p>
                        Carretera Tlayecac - Huitzililla,<br>
                        Aerodromo de Huitzililla, Huitzililla,<br>
                        Cuautla, Morelos.
                    </p>
                    <a href="https://goo.gl/maps/hkCreFUqCkt">Ver aquí</a>
                @elseif($b->dropzone->id == 2)
                    <h4>Skydive Puebla</h4>
                    <p>
                        Aerodrómo de Atlixco,<br>
                        Av. 6 Sur de Atlixco, <br>
                        Atlixco, Puebla.
                    </p>
                    <a href="https://goo.gl/maps/emLFdv8wjGK2">Ver aquí</a>
                @elseif($b->dropzone->id == 3)
                    <h4>Skydive Puerto Escondido</h4>
                    <p>
                        Calle Las Brisas, <br>
                        Playa Zicatela,<br>
                        Puerto Escondido, Oaxaca.
                    </p>
                    <a href="https://goo.gl/maps/iGP41jkUQG52">Ver aquí</a>
                @endif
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
