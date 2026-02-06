<!DOCTYPE html>
<html>
<head>
    <title>Listado de Textos</title>
    <style>
        body { font-family: sans-serif; }
        .t-center {text-align: center;}
        h5, h4 {padding-bottom: -15px;}
        p, td, ul li { font-size: 11px; }
        table, th, td { text-align: justify;}
        td{white-space:nowrap;}
        .page-break {page-break-after: always;}
    </style>
</head>
<body>
    @if($b->dropzone->id == 1)
        <img src="{{ asset('img/logos/cuautla/logo_plane_cuautla.png') }}" height="70px">
    @elseif($b->dropzone->id == 2)
        <img src="{{ asset('img/logos/puebla/logo_plane_puebla.png') }}" height="70px">
    @elseif($b->dropzone->id == 3)
        <img src="{{ asset('img/logos/puerto/logo_plane_puerto.png') }}" height="70px">
    @endif
    <h4>Datos de la Reserva</h4>
    <table class="table table-responsive"  width="100%" class="border-black" border="1">
        <tr>
            <th>Codigo de Reserva:</th>
            <td>{{ $b->code }}</td>
        </tr>
        <tr>
            <th>Fecha y Hora del Salto:</th>
            <td>{{ $b->jump_date->format('d-m-Y').' a las '.\Carbon\Carbon::parse($b->jump_time)->format('H:i:s') }} horas </td>
        </tr>
        <tr>
            <th>Tipo de Salto</th>
            <td>{{ $b->getJump()->description }}</td>
        </tr>
        @if($b->getReferralBySon()!=null)
            <tr>
                <th>
                    Invitado por:
                </th>
                <td>
                    {{ $b->getReferralBySon()->getParent()->org_name }}
                </td>
            </tr>
        @endif
    </table>
    <h3>Pagos Realizados</h3>
    <table class="table table-responsive"  width="100%" class="border-black" border="1">
        <tr>
            <th>Fecha</th>
            <th>Referencia</th>
            <th>Descripcion</th>
            <th>Tipo de Movimiento</th>
            <th>Importe</th>
        </tr>
        @if($b->getPayments()==null)
            <tr>
                <td colspan="4" class="warning text-center">
                    * No se han realizado pagos *
                </td>
            </tr>
        @else
            @foreach($b->getPayments() as $p)
                <tr  style="font-size: .8em">
                    <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d-M-y')}}</td>
                    <td>{{ $p->transaction_string }}</td>
                    <td>{{ $p->concept }}</td>
                    <td>{{ $p->type }}</td>
                    <td>$ {{ $p->amount }} {{ $p->currency }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="3" style="text-align: center">Total de Pagos Realizados</th>
                <td> $ {{$b->getPaymentsTotal()}} MXN</td>
            </tr>
        @endif
    </table>
    <h4>Estado de la Reserva</h4>
    <table class="table table-responsive"  width="100%" class="border-black" border="1">
        <tr>
            <th style="text-align: right; width: 50%;">Total a Pagar </th>
            <td style="text-align: left; width: 50%;">$ {{ $b->getReservationTotal() }} MXN</td>
        </tr>
        @if(\App\Payment::where('booking_id',$b->id)->get()->count()==0)
            <tr>
                <td colspan="2" align="center">
                    <p class="alert alert-info">
                        No tenemos ningun pago registrado, te invitamos a realizar
                        tu depósito (de ${{ $b->getJump()->desired_deposit }}
                        o el pago total en el siguiente enlace:
                    </p>
                    <a href="#" class="btn btn-block btn-sm btn-flat btn-info">
                        Realizar un Pago
                    </a>
                </td>
            </tr>
        @else
            <th style="text-align: right; width: 50%;">Total de Pagos Realizados</th>
            <td style="text-align: left; width: 50%;">- $ {{ $b->getPaymentsTotal() }} MXN</td>
        @endif
        <tr>
            <th style="text-align: right; width: 50%;">Diferencia por pagar en la Zona de Salto</th>
            <td style="text-align: left; width: 50%;">$ {{ $b->getReservationDiff() }} MXN</td>
        </tr>
    </table>
    @foreach($b->customers as $c)
        <h3 class="t-center">RESTRICCIONES</h3>

        <h4>PESO: ________ kg.</h4>
        <h5>Peso límite: 90 kg (Incluyendo la ropa que llevas puesta para tu salto)</h5>
        <p>Por favor revisa las proporciones de peso-altura. En caso de que requieras aprobación en la zona de salto (serás pesado en nuestras instalaciones con una báscula certificada), nuestros instructores tendrán que evaluar y analizar factores técnicos (situaciones físicas y climatológicas) decidiendo si es posible hacer el salto En caso de exceder el peso límite deberás realizar un pago de $50.00 por cada kilo que exceda, hasta un máximo de 109 kg.</p>

        <h4>EDAD: ________ años.</h4>
        <h5>A partir de 7 años | Más de 25 kg | 1.20 m de altura mínimo</h5>
        <p>Los menores de 18 años (sin INE o pasaporte que verifique su edad) necesitan autorización presencial de su padre/madre o tutor legal acompañado del documento oficial de identificación del menor (credencial escolar, pasaporte, actada de nacimiento), así como del tutor legal.</p>

        <h4>ENFERMEDADES</h4>
        <h5>Si tienes alguna de las siguientes afecciones, es probable que no puedas realizar el salto. Consulta a tu médico sobre la viabilidad de realizar esta actividad y en todo caso, traer constancia médica de que puedes realizar el salto. Firmarás una carta responsiva.</h5>
        <p>Señala s tienes alguna de las siguientes enfermedades:</p>
        <p style="padding-bottom: -10px;">__Enfermedades:</p>
        <table style="width: 100%;margin-left: 5px;">
            <tbody>
                <tr>
                    <td>__Cardiacas</td>
                    <td>__Cirugías recientes</td>
                    <td>__Bronquitis Crónica</td>
                </tr>
                <tr>
                    <td>__Pulmonares</td>
                    <td>__Desmayos recurrentes</td>
                    <td>_Asma severo</td>
                </tr>
                <tr>
                    <td>__Huesos (esclerosis múltiple)</td>
                    <td>__Epilepsia</td>
                    <td>__Anemia severa</td>
                </tr>
                <tr>
                    <td>__Oídos</td>
                    <td>__Dislocaciones recurrentes</td>
                    <td></td>
                </tr>
                <tr>
                    <td>__Sinusitis</td>
                    <td>__Trastornos en al columna vertebral</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        <p>Gripa: No es recomendable saltar si padeces gripa (cambios de presión).Lentes de contacto: Avisar a tu instructor antes de saltar.</p>

        <h4>OTRAS RESTRICCIONES</h4>
        <h5>Bebidas alcohólicas y/o estupefacientes</h5>
        <p>Para realizar tu salto no tienes que haber ingerido bebidas alcohólicas o estupefacientes al menos 24 horas antes de tu llegada a la zona de salto, estodebido a cambios de presión y falta de oxígeno en el cuerpo ocasionado por la altura y es posible que tengas sensaciones de mareo o vómito.</p>
        <h5>Buceo</h5>
        <p>Para realizar tu salto no debes haber practicado inmersiones al menos 24 horas antes de la actividad.</p>
        <h5>Suspensión de actividades</h5>
        <p>Las actividades serán suspendidas temporalmente debido a:</p>
        <ul>
            <li>
                Presencia de lluvia
                <ul>
                    <li>Nubosidad</li>
                    <li>Viento superior a 15 nudos</li>
                    <li>Restricciones de espacio aéreo controlado</li>
                    <li>Situaciones no contraladas</li>
                </ul>
            </li>
        </ul>
        <p style="padding-top: -10px;">En viento superior a 10 nodos, personas con menos de 50 kg quedarán sujetas a evaluación de los instructores para realizar el salto.</p>

        <div class="t-center">
            <p>________________________________</p>
            <p>Firma de Conformidad <strong>{{ $c->FullName() }}</strong></p>
        </div>
        <div class="page-break"></div>
    @endforeach

</body>
</html>
