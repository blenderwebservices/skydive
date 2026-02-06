@extends('layouts.bookings')

@section('title', 'Reservación en Línea - Selección de Salto')

@section('content')

<header class="main-header no-margin-bottom">
    <div class="container">
        <h1 class="page-title">Reservación de Referidos en {{ $dz->name }}</h1>

        <ol class="breadcrumb pull-right">
            <li><a href="/">{{ trans('titles.home') }}</a></li>
            <li class="active">{{ trans('titles.bookings') }}</li>
        </ol>
    </div>
</header>

<div class="container">
    <hr class="dotted">
    <div class="container">
        <ul class="progressbar">
            <li class="active">Tipo de Salto</li>
            <li>Cantidad de Personas</li>
            <li>Fecha & Hora</li>
            <li>Datos de Reserva</li>
            <li>Confirmación</li>
            <li>Pago</li>
        </ul>
    </div>
    <div class="progress progress-xs">
        <div class="progress-bar" role="progressbar" aria-valuenow="16.66" aria-valuemin="0" aria-valuemax="100" style="width: 16.66%">
        </div>
    </div>
    <hr class="dotted">
    <div class="row">
        <div class="col-xs-12">
            @if($ref!=null)
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-primary">
                            <div class="panel-body text-center">
                                <p>Has sido invitado por:</p>
                                <h4 style="margin: 0;">{{ $ref->org_name }}</h4>
                                <p>Por favor, sigue los pasos a continuación.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <div class="row">
                @foreach($dz->jumps as $jump)
                    @if($jump->online_deposit!=0)
                    <div class="col-md-8 col-md-offset-2 col-sm-12">
                        <div class="pricign-box pricign-box-pro animated fadeInUp animation-delay-9">
                            <div class="pricing-box-header">
                                <h2>{{$jump->description}}</h2>
                                <p>(de 1 a 5 Personas)</p>
                            </div>
                            <div class="pricing-box-price">
                                <h3>$ {{ number_format($jump->desired_price,0,'.',',') }} <sub>x persona (pago de contado)</sub> </h3>
                            </div>
                            <div class="pricing-box-content">
                                <ul>
                                    <li><i class="fa fa-plane"></i> Altitud de {{$jump->altitude}} </li>
                                    <li><i class="fa fa-check"></i> Reserva con ${{ number_format($jump->online_deposit,0,'.',',') }} MXN x persona.</li>
                                    @if($dz->id==1)
                                        <li><i class="fa fa-car"></i> a 1 Hora de la Salida a Cuernacava CDMX (<a href="https://goo.gl/maps/JEANLmKQqk72" target="_blank">ver mapa</a>)</li>
                                    @elseif($dz->id==2)
                                        <li><i class="fa fa-car"></i> a 2 Horas de la Ciudad de Mexico (<a href="https://goo.gl/maps/L242ZZBfgPu" target="_blank">ver mapa</a>)</li>
                                    @else
                                        <li><i class="fa fa-car"></i> Ver Ubicación (<a href="https://goo.gl/maps/r7uorZKMEF42" target="_blank">ver mapa</a>)</li>
                                    @endif
                                    <li><i class="fa fa-ban"></i>Reserva con 72 horas de Anticipación</li>
                                    <li><i class="fa fa-ban"></i>(**) No Incluye servicios de fotos o video</li>
                                </ul>
                            </div>
                            <div class="pricing-box-footer">
                                <a href="{{ route('online.step.two',[$dz->id,$jump->id]) }}" class="btn btn-ar btn-primary">Reservar en Linea</a>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach

            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="well">
                        <p>Método de pago en línea a través de:</p>
                        <div class="col-sm-12 col-sm-offset-4">
                            <img class="img-responsive" src="{{ asset('img/openpay/openpay.png') }}" alt="openpay logo img">
                        </div>
                        <p>Tarjetas de crédito:</p>
                        <div class="col-sm-12 col-sm-offset-3">
                            <img class="img-responsive" src="{{ asset('img/openpay/cards1.png') }}" alt="Tarjetas de crédito img">
                        </div>
                        <p>Tarjetas de débito:</p>
                        <img class="img-responsive" src="{{ asset('img/openpay/cards2.png') }}" alt="Tarjetas de crédito img">
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="alert alert-info">
                        <ul>
                            <li>
                                En caso de requerir atencion personalizada para grupos, llamar a nuestras oficinas.
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="alert alert-warning">
                        <ul>
                            <li>
                                (*) Reservaciones con pago via Oxxo o Ventanilla Bancaria estarán disponibles solo por 48 horas,
                                de no registrarse el pago, se eliminará la reservación y deberán realizar una nueva o llamar
                                a nuestras oficinas.
                            </li>
                            <li>
                                (**) Los precios expresados no incluyen ninguno de nuestros servicios de fotos o video.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <section>
                <div class="panel panel-primary">
                    <div class="panel-heading"><i class="fa fa-envelope-o"></i> {{ trans('bookings.extra_info') }}</div>
                    <div class="panel-body">
                        <!-- Business Hours -->
                        <h4 class="section-title no-margin-top">{{ trans('bookings.hours') }}</h4>
                        <ul class="list-unstyled">
                            <li><strong>{{ trans('bookings.schedule') }}</strong> 9am - 6pm</li>
                        </ul>
                        <h4 class="section-title no-margin-top">{{ trans('bookings.contact') }}</h4>
                        <address>
                            <strong>Skydive Cuautla</strong><br>
                            <abbr title="Phone">Teléfono:</abbr><phone>+52(55)55178529</phone><br>
                            <abbr title="Whatsapp">Whatsapp:</abbr><whatsapp>+52(55)55178529</whatsapp><br>
                            E-mail: <a href="#">info@skydivecuautla.com</a>
                        </address>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<div style="min-height: 200px"></div>

@endsection

@section('customscripts')
    <style>

        .container {
            padding: 0;
        }
        .progressbar {
            counter-reset: step;
        }
        .progressbar li {
            list-style-type: none;
            width: 16.66%;
            float: left;
            font-size: 12px;
            position: relative;
            text-align: center;
            text-transform: uppercase;
            color: #7d7d7d;
        }
        .progressbar li:before {
            width: 30px;
            height: 30px;
            content: counter(step);
            counter-increment: step;
            line-height: 30px;
            border: 2px solid #7d7d7d;
            display: block;
            text-align: center;
            margin: 0 auto 10px auto;
            border-radius: 50%;
            background-color: white;
        }
        .progressbar li:after {
            width: 100%;
            height: 2px;
            content: '';
            position: absolute;
            background-color: #7d7d7d;
            top: 15px;
            left: -50%;
            z-index: -1;
        }
        .progressbar li:first-child:after {
            content: none;
        }
        .progressbar li.active {
            color: green;
        }
        .progressbar li.active:before {
            border-color: #55b776;
        }
        .progressbar li.active + li:after {
            background-color: #55b776;
        }
    </style>
    @if($dz->id==2)
        <style>
            .main-header{
                background-color:rgb(231,60,60);
            }

            .pricign-box-pro{
                border-color:rgb(231,60,60);
            }

            .pricign-box-pro > .pricing-box-header{
                background-color:rgb(231,60,60);
            }
            .panel-primary{
                border-color: rgb(231,60,60);
            }

            .panel-primary .panel-heading, .panel-primary .panel-footer{
                background-color: rgb(231,60,60);
            }

            .btn-ar.btn-primary{
                background: rgb(231,60,60);
                border-color: rgb(231,60,60);
            }

        </style>
    @elseif($dz->id==3)
        <style>

            .main-header{
                background-color: rgb(237,156,40);
            }
            .pricign-box-pro{
                border-color: rgb(237,156,40);
            }

            .pricign-box-pro > .pricing-box-header {
                background-color: rgb(237,156,40);
            }

            .panel-primary{
                border-color: rgb(237,156,40);
            }

            .panel-primary .panel-heading, .panel-primary .panel-footer{
                background-color: rgb(237,156,40);
            }

            .btn-ar.btn-primary{
                background: rgb(237,156,40);
                border-color: rgb(237,156,40);
            }

        </style>
    @endif
@endsection