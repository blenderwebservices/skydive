<!DOCTYPE html>
<html>
<head>

</head>

<body>
    @if($dz->id == 1)
        <img src="img/logos/cuautla/logo_plane_cuautla.png" height="70px">
    @elseif($dz->id == 2)
        <img src="img/logos/puebla/logo_plane_puebla.png" height="70px">
    @elseif($dz->id == 3)
        <img src="img/logos/puerto/logo_plane_puerto.png" height="70px">
    @endif
    <h3>
        Booking List  <small style="font-size: 12px">Date: {{ $date->format('l d-M-Y') }}</small>
    </h3>

    <table width="100%" class="border-black" border="1">
        <tr style="text-align: center; font-weight: bold;">
            <td>Hour</td>
            <td>Code</td>
            <td>Altitude</td>
            <td>Confirmed</td>
            <td>Tandem</td>
            <td>Full Name</td>
            <td>Phone</td>
        </tr>

        @foreach($bookings as $b)
            <tr>
                <td>
                    {{ \Carbon\Carbon::parse($b->jump_time)->format('h:i') }}
                </td>
                <td style="max-width: 10%;">
                    {{ $b->code }}
                </td>
                <td>
                    {{ $b->getJump()->altitude }}
                </td>
                <td style="text-align:center; max-width: 10%;">
                    @switch($b->is_confirmed)
                        @case(3)
                            <p>YES</p>
                            @break
                        @case(2)
                            <p>50%</p>
                            @break
                        @default
                        <span class="label label-warning">-</span>
                    @endswitch
                </td>
                <td style="text-align: center;">
                    <b>{{ $b->customers->count() }}</b>
                </td>
                @if($b->getLeader()!=null)
                    <td>
                        {{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name}}
                        @if($b->customers->count()>0)
                            <table border="0" width="100%">
                            @foreach($b->customers as $c)
                                    @if($c->pivot->clave_promo!=null and $c->pivot->clave_promo!="0" )
                                        <tr style="font-size: 10px;">
                                            <td style="width: 70%;">{{ $c->first_name.' '.$c->last_name }}</td>
                                            <td style="width: 30%;">
                                                @if($c->pivot->clave_promo!="0")
                                                    @if(\App\Offer::find($c->pivot->clave_promo)!=null)
                                                        {{ \App\Offer::find($c->pivot->clave_promo)->code }}
                                                    @else
                                                        {{ $c->pivot->clave_promo }}
                                                    @endif
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                            @endforeach
                            </table>
                        @endif
                    </td>
                    <td>
                        {{ $b->getLeader()->phone }}
                    </td>
                @else
                    <td>
                    @foreach($b->customers as $cus)
                        {{ $cus->first_name.' '.$cus->last_name}}
                    @endforeach
                    </td>
                    <td>N/A</td>
                @endif

            </tr>
        @endforeach
    </table>


    <div class="page-break"></div>
    @if($dz->id == 1)
        <img src="img/logos/cuautla/logo_plane_cuautla.png" height="100px">
    @elseif($dz->id == 2)
        <img src="img/logos/puebla/logo_plane_puebla.png" height="100px">
    @elseif($dz->id == 3)
        <img src="img/logos/puerto/logo_plane_puerto.png" height="100px">
    @endif
    <h3>
        Payment Control <small style="font-size: 12px">Date: {{ $date->format('l d-M-Y') }}</small>
    </h3>

    <table width="100%" class="border-black" border="1">
        <tr>
            <td style="max-width: 8%; text-align: left;">Hour</td>
            <td style="max-width: 8%; text-align: left;">Pax</td>
            <td style="max-width: 20%; text-align: left;">Full Name</td>
            <td style="max-width: 46%; text-align: left;">Payment Data</td>
            <td style="max-width: 6%; text-align: left;">Receipt</td>
            <td style="max-width: 10%; text-align: left;">Code</td>
        </tr>
        @foreach($bookings as $b)
            @if($b->getPayments()->count()!=0)
            <tr>
                <td style="width: 8%; text-align: left;">
                    {{ \Carbon\Carbon::parse($b->jump_time)->format('h:i') }}
                </td>
                <td style="width: 8%; text-align: left;">
                    <b>{{ $b->customers->count() }} </b>
                </td>
                @if($b->getLeader()!=null)
                    <td style="text-align: left;">{{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name}}</td>
                @else
                    <td style="width: 30%; text-align: left;">
                        @foreach($b->customers as $cus)
                            {{ $cus->first_name.' '.$cus->last_name}}
                        @endforeach
                    </td>
                @endif
                <td style="width: 44%; text-align: left;">
                    @if($b->getPayments()->count()>0)
                        <table border="0" width="100%" style="font-size: 12px; table-layout: fixed; border: none;">
                        @foreach($b->getPayments() as $p)
                                <tr style="text-align: center;">
                                    <td style="width: 20%; text-align: left;">
                                        {{ $p->created_at->format('d-m-Y') }}
                                    </td>
                                    <td style="width: 15%; max-width: 20%;overflow:hidden; word-wrap:break-word; text-align: left;">
                                        {{ $p->transaction_string }}
                                    </td>
                                    <td style="width: 60%; text-align: left; overflow: hidden;">
                                        {{ $p->type }}
                                    </td>
                                    <td style="width: 20%; text-align: right;">
                                        {{ number_format($p->amount, 2, '.', ',') }}
                                    </td>
                                </tr>
                        @endforeach
                        </table>
                    @endif
                </td>
                <td style="width: 6%; text-align: left;">
                    @if($b->getPayments()->count()>0)
                        <table border="0" width="100%" style="font-size: 12px; table-layout: fixed; border: none;">
                            @foreach($b->getPayments() as $p)
                                @if($p->amount != $p->receipt_amount && $p->receipt_amount > 0)
                                    <tr><td>{{ number_format($p->receipt_amount, 2, '.', ',') }}</td></tr>
                                @endif
                            @endforeach
                        </table>
                    @endif
                </td>
                <td style="width: 5%; text-align: left;">
                    {{ $b->code }}
                </td>
            </tr>
            @endif
        @endforeach
    </table>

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
    </body>
</html>