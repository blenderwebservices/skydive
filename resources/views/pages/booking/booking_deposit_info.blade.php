<?php use Collective\Html\FormFacade; ?>


@extends('layouts.main')

@section('meta-tags')
  <title>Reservas en Línea | Skydive Cuautla</title>
  <meta name="description" content="Reserva con nosotros a través de nuestro Sistema en Línea">
@stop

@section('content')

    <header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">{{ trans('titles.bookings') }}</h1>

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
                        <h3>Imprimir Datos de Deposito</h3>
                        <div class="table table-responsive">
                            <table class="table table-responsive table-bordered table-hover">
                                <tbody>
                                <tr>
                                    <th colspan="2" class="text-center text-uppercase"> <b>Total a Pagar en Ventanilla Bancaria</b></th>
                                </tr>
                                <tr>
                                    <th>Costo del Salto</th>
                                    <td>$ {{ number_format($b->getJump()->desired_price) }}</td>
                                </tr>
                                <tr>
                                    <th>Cant. Pasajeros</th>
                                    <td>{{ $b->customers->count() }}</td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td>$ {{ number_format($b->customers->count()*($b->getJump()->desired_price)) }}</td>
                                </tr>
                                <tr>
                                    <th colspan="2" class="text-center text-uppercase">Datos para <b>Deposito</b> Bancario</th>
                                </tr>
                                <tr>
                                    <th>Banco</th>
                                    <td>BBVA Bancomer</td>
                                </tr>
                                <tr>
                                    <th>Nro de Cuenta</th>
                                    <td>0192373750</td>
                                </tr>
                                <tr>
                                    <th>A Nombre de</th>
                                    <td>Centro Deportivo de Paracaidismo Cuautla, A.C.</td>
                                </tr>
                                <tr>
                                    <th>Enviar Datos de Deposito a</th>
                                    <td>info@skydivecuautla.com o subir archivo a *mis reservas*</td>
                                </tr>
                                <tr>
                                    <td colspan="2">&nbsp;</td>
                                </tr>
                                <tr>
                                    <th colspan="2" class="text-center text-uppercase">Datos para <b>Transferencia</b> Bancaria</th>
                                </tr>
                                <tr>
                                    <th>Banco</th>
                                    <td>BBVA Bancomer</td>
                                </tr>
                                <tr>
                                    <th>Nro de Cuenta</th>
                                    <td>012180001923737503</td>
                                </tr>
                                <tr>
                                    <th>A Nombre de</th>
                                    <td>Centro Deportivo de Paracaidismo Cuautla, A.C.</td>
                                </tr>
                                <tr>
                                    <th>Enviar Datos de Deposito a</th>
                                    <td>info@skydivecuautla.com (con asunto codigo de reservación) o subir archivo directamente a *mis reservas*</td>
                                </tr>
                                <tr>
                                    <td class="alert alert-danger" colspan="2">
                                        <ul>
                                            <li>Te recordamos que tu reserva será eliminada luego de 24 Horas si no se recibe el depósito correspondiente.</li>
                                        </ul>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="panel-footer hidden-print">
                        <div class="row">
                            <form>
                                <div class="col-lg-6 col-lg-offset-3 col-sm-12">
                                    <a class="btn btn-block btn-warning" href="#" onclick="window.print();">Imprimir</a>
                                    <a class="btn btn-block btn-danger" href="{{ route('paypal.calendar') }}">Finalizar</a>
                                </div>
                            </form>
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
                                <strong>Skydive Cuautla</strong><br>
                                Av. Euskaro # 86,<br>
                                Colonia Industrial,<br>
                                Delegacion Gustavo A. Madero, CP. 07800 <br>
                                Mail: <a href="#">info@skydivecuautla.com</a>
                            </address>

                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection