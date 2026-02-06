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
                        <h2 class="alert alert-danger">Su pago no se ha podido revisar, en breve le llegara un correo con la informacion de deposito.</h2>
                    </div>
                    <div class="panel-footer">
                        <div class="row">
                            <form>
                                <div class="col-lg-6">
                                    <a class="btn btn-block btn-danger" href="{{ route('paypal.calendar') }}">Salir y hacer otra reservacion</a>
                                </div>

                                <div class="col-lg-6">
                                    <button type="submit" class="btn btn-block btn-success">Intentar de Nuevo<small>(con Paypal)</small></button>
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

@section('customscripts')


@endsection