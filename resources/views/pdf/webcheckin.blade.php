<!DOCTYPE html>
<html>
<head>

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
    <h4>Datos del Organizador</h4>
    <table class="table table-responsive"  width="100%" class="border-black" border="1">
        <tr>
            <th>{{ $b->org_name }}</th>
            <td>{{ $b->org_email }} </td>
            <td>{{ $b->org_phone }} </td>
        </tr>
    </table>
    <h4>Datos del Grupo</h4>
    <table class="table table-responsive"  width="100%" class="border-black" border="1">
        @foreach($b->customers as $c)
            <tr>
                <td >
                    <input type="text" class="form-control" name="first_name{{$c->id}}" value="{{ $c->first_name }}">
                </td>
                <td>
                    <input type="text" class="form-control" name="last_name{{$c->id}}" value="{{ $c->last_name }}">
                </td>
                <td class="text-center"> $
                    @if($c->pivot->has_price!=null)
                        {{ $c->pivot->has_price }}
                    @else
                        {{ $b->getJump()->desired_price-\Cartalyst\Sentinel\Native\Facades\Sentinel::getUser()->is_partner_commission }}
                    @endif
                    MXN
                </td>
            </tr>
        @endforeach
        <tr>
            <th colspan="2"  style="text-align: center">Total</th>
            <td>$ {{ $b->getReservationTotal() }} MXN</td>
        </tr>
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

    <div class="page-break"></div>
    @if($b->dropzone->id == 1)
        <img src="{{ asset('img/logos/cuautla/logo_plane_cuautla.png') }}" height="70px">
    @elseif($b->dropzone->id == 2)
        <img src="{{ asset('img/logos/puebla/logo_plane_puebla.png') }}" height="70px">
    @elseif($b->dropzone->id == 3)
        <img src="{{ asset('img/logos/puerto/logo_plane_puerto.png') }}" height="70px">
    @endif
    </body>
<style>
    table.border-black, th, td {
        border: 1px solid black;
        border-collapse: collapse;
        text-align: justify;
    }

    table, th, td {
        text-align: justify;
    }

    td{
        white-space:nowrap;
    }
    .page-break {
        page-break-after: always;
    }
</style>
</html>