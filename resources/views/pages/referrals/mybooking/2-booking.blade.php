<?php use Collective\Html\FormFacade; ?>


@extends('layouts.bookings')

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
                    <form method="post" action="{{ route('ref.booking.confirm',[$b->code]) }}" role="form">
                        {{ csrf_field() }}
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <table class="table table-responsive">
                                        @if($b->is_confirmed==3)
                                            <tr>
                                                <td colspan="2" class="success text-center" style="color: darkgreen; font-weight: bold">Reservación Confirmada</td>
                                            </tr>
                                        @elseif($b->is_confirmed==2)
                                            <tr>
                                                <td colspan="2" class="info text-center" style="color: darkblue; font-weight: bold">Reservación Confirmada</td>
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
                                        <tr>
                                            <td colspan="2">
                                                <h4>Tipo de Reserva</h4>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">
                                                @if($b->isReferral()!=null)
                                                    Referido, aceptaste la invitación de <b>{{ $b->isReferral()->getParent()->org_name }}</b>
                                                @elseif($b->seller_id != null)
                                                    Reservación Telefónica hecha con <b>{{ $b->seller->first_name }} {{ $b->seller->last_name }}</b>
                                                @else
                                                    Reservación en Linea
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                    <h4>Datos del Organizador</h4>
                                    <table class="table table-responsive">
                                        <tr>
                                            <th>{{ $b->org_name }}</th>
                                            <td>{{ $b->org_email }} </td>
                                            <td>{{ $b->org_phone }} </td>
                                        </tr>
                                    </table>
                                    <h4>Detalles del Grupo</h4>
                                    <p class="alert alert-info">Por favor, edite los nombres de los participantes y luego haga click en el boton para confirmar la reservación.</p>
                                    <p class="alert alert-info">Please, edit all participant names and then click on the green button to confirm the reservation.</p>
                                    <table class="table table-responsive">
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
                                    </table>
                                    <h4>Pagos Realizados</h4>
                                    <table class="table table-responsive" >
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Referencia</th>
                                            <th>Tipo de Movimiento</th>
                                            <th>Importe</th>
                                        </tr>
                                        @if(\App\Payment::where('booking_id',$b->id)->get()==null)
                                            <tr>
                                                <td colspan="4" class="warning text-center">
                                                    * No se han realizado pagos *
                                                </td>
                                            </tr>
                                        @else
                                            @foreach(\App\Payment::where('booking_id',$b->id)->get() as $p)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($p->created_at)->format('l d-M-y')}}</td>
                                                    <td>{{ $p->transaction_string }}</td>
                                                    <td>{{ $p->type }}</td>
                                                    <td>$ {{ $p->amount }} {{ $p->currency }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Estado de tu Reservación</h4>
                                    <table class="table table-responsive">
                                        <tr>
                                            <td>Total Reserva</td>
                                            <td>{{ $b->getReservationTotal() }}</td>
                                        </tr>
                                        @foreach($b->getPayments() as $p)
                                        <tr>
                                            <td>{{ $p->concept }}</td>
                                            <td>- $ {{ $p->amount }} {{ $p->currency }}</td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <td>Por Pagar en la Zona de Salto</td>
                                            <td>{{ $b->getReservationDiff() }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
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
                                <div class="col-lg-4 col-sm-6 pull-left">
                                    <a class="btn btn-block btn-flat btn-danger" href="{{ route('ref.booking') }}"><i class="fa fa-arrow-left"></i></a>
                                </div>
                                <div class="col-lg-6 col-sm-6 pull-right">
                                    @if($b->is_confirmed==1 or $b->is_confirmed==0)
                                        <button type="submit" class="btn btn-block btn-flat btn-success">Confirmar Reservación</button>
                                    @else
                                        <button type="submit"  class="btn btn-block btn-flat btn-success">Confirmar Reservación</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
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
        padding:0;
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