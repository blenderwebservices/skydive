
@extends('layouts.bookings')

@section('title', 'Referidos - Invitación')

@section('content')
    <header class="main-header no-margin-bottom" style="background-color: darkgray;">
        <div class="container">
            <h1 class="page-title">Invitación de Referidos</h1>
        </div>
    </header>

    <div class="container">
        <hr class="dotted">
        <div class="row">
            <div class="col-md-8 col-md-offset-2 text-center">
                <div class="row">
                    <h4>
                        <span>{{ $ref->org_name }}</span>
                        <br>
                        ha reservado en
                    <span>
                        {{ $ref->dropzone->name }}
                    </span>
                        para hacer un salto en paracaídas el día
                        <span>{{ $ref->jump_date->format('d-m-Y') }}</span>.
                        Y te ha invitado a que realices la misma experiencia.
                    </h4>
                    <h4>
                        <span>{{ $ref->getLeader()->first_name }}</span> obtendrá un beneficio si tú reservas tu salto
                        (con el deposito correspondiente) en el link que se presenta más abajo
                        <br>
                        <!--<small style="color: darkred;">(será necesario el pago de un depósito en línea)</small>-->
                    </h4>
                    <h4 style="color: #0099da;">
                        Reserva en este momento con solo $1,000.00 MXN, elije tu fecha de salto, invita a tus amigos
                        y por cada uno que haga su reservación y deposito recibirás una bonificación de $400.00 MXN
                        a tu salto!
                    </h4>

                    <h4>
                        Invita a 7 amigos tu salto costara $1,000.00 <b>¡solamente tu deposito!</b>
                    </h4>

                    <h4>
                        Acepta la invitación de <span>{{ $ref->getLeader()->first_name }}</span> y obtén tus beneficios YA!
                    </h4>


                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ route('referral.step.one',[$ref->dropzone_id,$ref->code]) }}" class="btn btn-flat btn-block btn-success">
                            ¡Reserva Ahora!
                        </a>
                    </div>
                </div>

                <div class="row">
                    <h4>
                        Acerca del salto tándem: <a class="enlace" href="{{ route('referral.tandem') }}">información</a>
                    </h4>
                </div>

            </div>
        </div>

    </div>
    <div style="min-height: 200px"></div>

    <style>
        h3,h4{
            color: black;
        }


       span,.enlace {
        color: #0099da;
       }
    </style>
@endsection
