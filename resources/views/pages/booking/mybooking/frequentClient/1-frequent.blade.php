<?php use Collective\Html\FormFacade; ?>


@extends('layouts.bookings')

@section('title', 'Datos de Reservación')

@section('content')

    <header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">Asociados en {{ $b->dropzone->name }}</h1>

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
                                    <h4>Panel de {{ $b->org_name }}</h4>
                                    <table class="table table-responsive">
                                        <tr>
                                            <th>Código de Invitación:</th>
                                            <td>{{ $b->code }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xs-12">
                                    <h4>Invitaciones Aceptadas</h4>
                                    <table class="table table-responsive" >
                                        <tr>
                                            <th>Fecha</th>
                                            @if($b->budget == 'FREQUENT')<th>Movimientos</th>@endif
                                            <th>Referencia</th>
                                        </tr>
                                        @if($b->getPayments()==null)
                                            <tr>
                                                <td colspan="4" class="warning text-center">
                                                    * No se han registrado Invitados *
                                                </td>
                                            </tr>
                                        @else
                                            @foreach($b->getPaymentsInvite() as $p)
                                                <tr  style="font-size: .8em">
                                                    <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d-M-y')}}</td>
                                                    @if($b->budget == 'FREQUENT')<td>{{ $p->amount }}</td>@endif
                                                    <td>{{ $p->transaction_string }}</td>
                                                </tr>
                                            @endforeach

                                            <tr>
                                                <th style="text-align: center">Pendientes por Redimir</th>
                                                @if($b->budget=='STAFF' OR $b->budget=='DIVER')
                                                    <td colspan="2">{{$b->getPaymentsInvite()->count() }} TICKET</td>
                                                @else
                                                    <td colspan="2">
                                                        $ {{$b->getPaymentsInviteTotal() }} MXN
                                                        <small>Solo aplicable a Saltos</small>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endif
                                    </table>
                                    @if($b->budget=='STAFF' OR $b->budget=='DIVER')
                                        <p>
                                            Por cada invitación aceptada recibirás un ticket de salto para utilizarlo en cualquiera de nuestras zonas.
                                        </p>
                                    @else
                                        <p>
                                            Por cada invitación aceptada te abonaremos ${{$b->promotion->promo_amount}}MXN que podrás utilizar cuando programes tu salto TANDEM o Curso AFF.
                                            (de acuerdo a nuestra lista de precios regulares).
                                        </p>
                                    @endif
                                </div>
                            </div>

                            @if($b->budget=='STAFF' OR $b->budget=='DIVER')
                            <div class="row">
                                <div class="col-xs-12">
                                    <h4>Invitaciones Redimidas</h4>
                                    <table class="table table-responsive" >
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Referencia</th>
                                            <th>Descripción</th>
                                        </tr>
                                        @if($b->getPayments()==null)
                                            <tr>
                                                <td colspan="4" class="warning text-center">
                                                    * No se han registrado invitados *
                                                </td>
                                            </tr>
                                        @else
                                            @foreach($b->getPaymentsInviteRedemtion() as $p)
                                                <tr  style="font-size: .8em">
                                                    <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d-M-y')}}</td>
                                                    <td>{{ $p->transaction_string }}</td>
                                                    <td>{{ $p->concept }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </table>
                                </div>
                            </div>
                            @endif
                            @if($b->promotion!=null AND $b->is_confirmed==3)
                                <div class="row">
                                    <div class="col-xs-12">
                                        @include('pages/booking/mybooking/frequentClient/2-frequent-promo',["b"=>$b])
                                    </div>
                                </div>
                            @endif
                            <p style="margin-top: 10px;margin-bottom: 0; font-size: .9em;">
                                Nota: Si cada amigo reserva por 2 o más personas, solo podrás redimir lo de una persona.
                            </p>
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
                                        <a target="_blank" href="https://goo.gl/maps/DQfoArdAu9k">Carr. Tlayecac - Huitzililla, Aerodromo de Huitzililla, Huitzililla, 62720 Cuautla, MOR.</a><br>
                                        Mail: <a href="#">info@skydivecuautla.com</a><br>
                                    @elseif($dz->id==2)
                                        <strong>Skydive Puebla</strong><br>
                                        <a target="_blank" href="https://goo.gl/maps/hCr66pxGkQ62">Av. 6 Sur de Atlixco, Aerodrómo de Atlixco, Atlixco, PUE.</a><br>
                                        Mail: <a href="#">info@skydivepuebla.com</a><br>
                                    @else
                                        <strong>Skydive PuertoEscondido</strong><br>
                                        <a target="_blank" href="https://goo.gl/maps/HKXN1wh3vZs">Las Brisas, Playa Zicatela, 70934 Brisas de Zicatela, OAX.</a><br>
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