<?php use Collective\Html\FormFacade; ?>


@extends('layouts.bookings')

@section('main-head')
    @include('parts.main.head')
@endsection

@section('title', 'Datos de Reservación')

@section('content')

    <header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">{{ trans('titles.bookings') }} en {{ $b->dropzone->name }}</h1>

            <ol class="breadcrumb pull-right">
                <li><a href="/">{{ trans('titles.home') }}</a></li>
                <li class="active">{{ trans('titles.bookings') }}</li>
            </ol>
        </div>
    </header>

    <div class="container">
        <hr class="dotted">
        <div class="row">
            <div class="col-md-8">
                <div class="panel panel-primary-dark animated fadeInDown">

                        <div class="panel-body">
                            <div class="row">
                                <div class="col-xs-12">
                                    <table class="table table-responsive">
                                        @if($b->is_confirmed==3)
                                            <tr>
                                                <td colspan="2" class="success text-center" style="color: darkgreen; font-weight: bold">Reservación Confirmada</td>
                                            </tr>
                                        @elseif($b->is_confirmed==2)
                                            <tr>
                                                <td colspan="2" class="info text-center" style="color: darkblue; font-weight: bold">Reservación No Confirmada</td>
                                            </tr>
                                        @elseif($b->is_confirmed==1)
                                            <tr>
                                                <td colspan="2" class="warning text-center" style="color: darkorange; font-weight: bold">Reservación No Confirmada</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="2" class="danger text-center" style="color: darkred; font-weight: bold">Reservación NO Confirmada</td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12">
                                    <h4>Datos de la Reserva</h4>
                                    <table class="table table-responsive">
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
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12">
                                    <h4>Datos del Organizador</h4>
                                    <table class="table table-responsive">
                                        <tr>
                                            <th>{{ $b->org_name }}</th>
                                            <td>{{ $b->org_email }} </td>
                                            <td>{{ $b->org_phone }} </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-10 col-xs-offset-1">
                                    @if($b->dropzone->getPromoActive()!=null)
                                        La fecha límite para que tus amigos hagan su depósito
                                        es {{ $b->jump_date->subDays(5)->format('d-m-Y') }}, después de esta fecha
                                        imprime tu estado de cuenta o guardalo en tu telefono
                                        para que lo muestres al llegar a la Zona de Salto:<br>
                                        <!--
                                        <a target="_blank" href="{{route('my.booking.webcheckin',[$b->code])}}" class="btn btn-flat btn-info">
                                            Hacer Web Check-In
                                        </a>
                                        -->
                                    @else
                                        imprime tu estado de cuenta o guardalo en tu telefono
                                        para que lo muestres al llegar a la Zona de Salto:<br>
                                        <!--
                                        <a target="_blank" href="{{route('my.booking.webcheckin',[$b->code])}}" class="btn btn-flat btn-info">
                                            Hacer Web Check-In
                                        </a>
                                        -->
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12">
                                    <form method="post" action="{{ route('my.booking.confirm',[$b->code]) }}" role="form">
                                    {{ csrf_field() }}
                                    <h4>Detalles del Grupo</h4>
                                    <!--
                                    <p class="alert alert-info">Por favor, edite los nombres de los participantes y luego haga click en el boton para actualizar la reservación.</p>
                                    <p class="alert alert-info">Please, edit all participant names and then click on the green button to update the reservation.</p>
                                    -->
                                        <table class="table table-responsive">
                                            <tr>
                                               <th>Integrantes</th>
                                               <th>Precio Individual</th>
                                            </tr>
                                        @foreach($b->customers as $c)
                                            <tr>
                                                <td>
                                                    {{$c->Fullname() }}
                                                    <!--
                                                    <input type="text" class="form-control" name="first_name{{$c->id}}" value="{{ $c->first_name }}">
                                                    -->
                                                </td>
                                                <td> $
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
                                            <th colspan=""  style="text-align: center">Total</th>
                                            <td>$ {{ $b->getReservationTotal() }} MXN</td>
                                        </tr>
                                    </table>
                                    <!--
                                    <div class="col-lg-6 col-lg-offset-3 col-sm-8 col-sm-offset-2 col-xs-12">
                                        @if($b->is_confirmed==1 or $b->is_confirmed==0)
                                            <button type="submit" class="btn btn-sm btn-block btn-flat btn-success">Confirmar Reservación</button>
                                        @else
                                            <button type="submit"  class="btn btn-sm btn-block btn-flat btn-success">Actualizar Reservación</button>
                                        @endif
                                    </div>
                                    -->
                                    </form>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12">
                                    <h4>Pagos Realizados</h4>
                                    <table class="table table-responsive" >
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
                                                <th colspan="4" style="text-align: center">Total de Pagos Realizados</th>
                                                <td> $ {{$b->getPaymentsTotal()}} MXN</td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12">
                                    <h4>Estado de la Reserva</h4>
                                    <table class="table">
                                        <tr>
                                            <th style="text-align: right; width: 50%;">Total a Pagar </th>
                                            <td style="text-align: left; width: 50%;">$ {{ $b->getReservationTotal() }} MXN</td>
                                        </tr>
                                        @if(\App\Payment::where('booking_id',$b->id)->get()->count()==0)
                                            <tr>
                                                <td colspan="2" align="center">
                                                    <p class="alert alert-info">
                                                        No tenemos ningun pago registrado, te invitamos a realizar tu depósito (de ${{ $b->getJump()->desired_deposit }}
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
                                </div>

                                @if($b->calculoPagarAhora()>0 and $b->getReservationDiff()!=0)
                                    <div class="col-sm-8 col-sm-offset-2 col-xs-12 text-center">
                                        <a target="_blank" href="{{ route('my.booking.payment',[$b->code,1]) }}" class="btn btn-flat btn-block btn-success">
                                            Promoción, Paga Ahora en Línea $ {{ $b->calculoPagarAhora() }}
                                        </a>
                                        <p>
                                            <small style="color: forestgreen;">
                                                Esta promoción estará vigente hasta el {{ $b->jump_date->subDays(5)->format('d-m-Y') }}
                                            </small>
                                            <br>
                                            @if($b->getReferrals()->count()>0)
                                                <small style="color: darkred;">
                                                    Al realizar el pago de $ {{ $b->calculoPagarAhora() }} MXN,
                                                    perderás el beneficio de
                                                    $ {{ $b->getPaymentsTotal()-$b->getPaymentsFilter() }} MXN
                                                    proporcionado por tus invitados.
                                                    <br>No se empalman promociones
                                                </small>
                                            @endif
                                        </p>
                                    </div>
                                @endif
                            </div>

                            @if($b->promotion!=null AND $b->is_confirmed==3)
                                <div class="row">
                                    <div class="col-xs-12">
                                        @include($b->promotion->template_booking,["b"=>$b])
                                    </div>
                                </div>
                            @endif

                            @if($b->is_confirmed==1 or $b->is_confirmed==0)
                                <div class="row">
                                    <div class="col-md-12">
                                        <p class="text-muted text-center">
                                            Por favor, indique que usted <span style="color: darkred;">ENTIENDE Y ESTA DE ACUERDO</span> con las siguientes condiciones.
                                        </p>
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <input type="checkbox" name="InputTerms" id="IT1" value="IT1" required="required">
                                                <label for="IT1">
                                                    Entiendo que el depósito no es reembolsable ni transferible.
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <input type="checkbox" name="InputTerms" id="IT2" value="IT2" required="required">
                                                <label for="IT2">
                                                    Entiendo que cada persona de la reservación debe ser mayor de 18 años, en caso de no serlo,
                                                    deberá ir acompañado de su tutor legal.
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <input type="checkbox" name="InputTerms" id="IT3" value="IT3" required="required">
                                                <label for="IT3">
                                                    Entiendo que el peso límite es de 90 kg. (En caso de superar este limite comunícate directamente a nuestras oficinas).
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <input type="checkbox" name="InputTerms" id="IT4" value="IT4" required="required">
                                                <label for="IT4">
                                                    Entiendo que el paracaidismo es una actividad al aire libre que depende del clima, y debido a esto,
                                                    es posible que deba estar en la zona de salto de 2 a 6 horas.
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <input type="checkbox" name="InputTerms" id="IT5" value="IT5" required="required">
                                                <label for="IT5">
                                                    Entiendo que solo se admiten cambios en la reserva hasta 48 Horas antes de la fecha indicada del salto.
                                                </label>
                                            </div>
                                            <div class="checkbox">
                                                <input type="checkbox" name="InputTerms" id="IT6" value="IT6" required="required">
                                                <label for="IT6">
                                                    Acepto que debo firmar una carta responsiva al llegar a la zona de salto.
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="panel-footer">
                            <div class="row">
                               &nbsp;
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
                            <h6><abbr title="Phone">P:</abbr><phone>+52(55)55178529</phone><br></h6>
                            <ul class="list-unstyled">
                                <li><strong>{{ trans('bookings.schedule') }}</strong> 9am - 6pm</li>
                            </ul>
                            <h4 class="section-title no-margin-top"> {{ trans('bookings.contact') }}</h4>
                            <address>
                                <address>
                                    @if($dz->id==1)
                                        <strong>Skydive Cuautla</strong><br>
                                        <a href="https://goo.gl/maps/DQfoArdAu9k">Carr. Tlayecac - Huitzililla, Aerodromo de Huitzililla, Huitzililla, 62720 Cuautla, MOR.</a><br>
                                        Mail: <a href="#">info@skydivecuautla.com</a><br>
                                    @elseif($dz->id==2)
                                        <strong>Skydive Puebla</strong><br>
                                        <a href="https://goo.gl/maps/hCr66pxGkQ62">Av. 6 Sur de Atlixco, Aerodrómo de Atlixco, Atlixco, PUE.</a><br>
                                        Mail: <a href="#">info@skydivepuebla.com</a><br>
                                    @else
                                        <strong>Skydive PuertoEscondido</strong><br>
                                        <a href="https://goo.gl/maps/HKXN1wh3vZs">Las Brisas, Playa Zicatela, 70934 Brisas de Zicatela, OAX.</a><br>
                                        Mail: <a href="#">info@skydivepuertoescondido.com</a><br>
                                    @endif
                                </address>
                            </address>

                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <div style="min-height: 100px">

    </div>

@endsection

@section('customscripts')
    <style>
        .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th{
            padding:5px;
        }
        .header-full-title h1{
            word-spacing:0;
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

@section('footer-data')
    @if($dz->id==1)
        <a href="http://www.skydivecuautla.com">Skydive Cuautla</a>.
    @elseif($dz->id==2)
        <a href="http://www.skydivepuebla.com">Skydive Puebla</a>.
    @elseif($dz->id==3)
        <a href="http://www.skydivepuertoescondido.com">Skydive Puerto Escondido</a>.
    @endif
@endsection