<?php use Collective\Html\FormFacade; ?>


@extends('layouts.main')

@section('meta-tags')
  <title>Reservación en Línea: Estado de la Reserva | Skydive Cuautla</title>
  <meta name="description" content="¡Gracias por reservar con nosotros!">
@stop

@section('content')

    <!-- Google Code for Reservaciones en L&iacute;nea Conversion Page -->
    <script type="text/javascript">
        /* <![CDATA[ */
        var google_conversion_id = 944342398;
        var google_conversion_language = "en";
        var google_conversion_format = "3";
        var google_conversion_color = "ffffff";
        var google_conversion_label = "nwF-COfv8W8Q_oqmwgM";
        var google_remarketing_only = false;
        /* ]]> */
    </script>
    <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
    </script>
    <noscript>
        <div style="display:inline;">
            <img height="1" width="1" style="border-style:none;" alt="" src="//www.googleadservices.com/pagead/conversion/944342398/?label=nwF-COfv8W8Q_oqmwgM&amp;guid=ON&amp;script=0"/>
        </div>
    </noscript>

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
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-primary-dark animated fadeInDown">
                            <div class="panel-body">
                                @if($b->getPayments()->count()>0)
                                    @if($b->getPayments()->count()==1)
                                        @foreach($b->getPayments() as $p)
                                            @if( strpos( $p->transaction_string, 'approved' ) !== false )
                                                <div class="alert alert-success">
                                                    <h3>Pago Exitoso</h3>
                                                </div>
                                            @else
                                                <div class="alert alert-warning">
                                                    <h3>Pago en Proceso</h3>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif
                                @endif
                                <h4>Datos de la Reserva</h4>
                                <table class="table table-responsive">
                                    <tr>
                                        <td>Código de Reserva:</td>
                                        <td style="font-weight: bolder;font-size: 1.2em;">{{ $b->code }}</td>
                                    </tr>
                                    <tr>
                                        <td>Fecha y Hora del Salto:</td>
                                        <td>{{ $b->jump_date->format('d-m-Y').' a las '.\Carbon\Carbon::parse($b->jump_time)->format('H:i:s') }} horas </td>
                                    </tr>
                                    <tr>
                                        <td>A nombre de:</td>
                                        <td>{{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name}}</td>
                                    </tr>
                                    <tr>
                                        <td>Tipo de Salto</td>
                                        <td>{{ $b->getJump()->description }}</td>
                                    </tr>
                                    <tr>
                                        <td>Cant. Personas:</td>
                                        <td>{{ $b->customers->count() }} personas</td>
                                    </tr>
                                </table>
                                <h4>Datos del Organizador</h4>
                                <table class="table table-responsive">
                                    <tr>
                                        <td>Nombre</td>
                                        <td>{{ $b->org_name }}</td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td>{{ $b->org_email }} </td>
                                    </tr>
                                    <tr>
                                        <td>Teléfono</td>
                                        <td>{{ $b->org_phone }} </td>
                                    </tr>
                                </table>
                                <h4>Detalles del Grupo</h4>
                                <table class="table table-responsive">
                                    <tr >
                                        <td>Integrantes</td>
                                        <td>Precio del Salto</td>
                                    </tr>
                                    @foreach($b->customers as $c)
                                        <tr>
                                            <td >
                                                {{ $c->first_name.' '.$c->last_name }}
                                            </td>
                                            <td > $
                                                @if($c->pivot->has_price!=null)
                                                    {{ $c->pivot->has_price }}
                                                @else
                                                    {{ $b->getJump()->desired_price }}
                                                @endif
                                                MXN
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                                <h4>Pagos Realizados</h4>
                                <table class="table table-responsive">
                                    <tr>
                                        <td>Fecha</td>
                                        <td>Referencia</td>
                                        <td>Tipo de Movimiento</td>
                                        <td>Importe</td>
                                    </tr>
                                    @foreach($b->getPayments() as $p)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($p->created_at)->format('l d-M-y')}}</td>
                                            <td>{{ $p->transaction_string }}</td>
                                            <td>{{ $p->type }}</td>
                                            <td>$ {{ $p->amount }} {{ $p->currency }}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </div>
                            <div class="panel-footer">
                                <div class="row">
                                    <div class="col-lg-6 col-lg-offset-3">
                                        <a class="btn btn-block btn-success btn-flat" href="{{ route('my.booking.code',[$b->code]) }}"> Ir al Panel de Mi Reserva</a>
                                    </div>
                                </div>
                            </div>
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
                                Av. Euzkaro # 86,<br>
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