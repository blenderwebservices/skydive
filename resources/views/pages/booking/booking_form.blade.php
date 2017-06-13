<?php
    use Collective\Html\FormFacade;
    use Illuminate\Support\Facades\Session;
?>

@extends('layouts.bookings')

@section('meta-tags')
  <title>Reservas en Línea | Skydive Cuautla</title>
  <meta name="description" content="Reserva con nosotros a través de nuestro Sistema en Línea">
@stop

@section('content')


    <header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">Reservando en {{ $dz->name }}</h1>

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
                <li>Tipo de Salto</li>
                <li>Cantidad de Personas</li>
                <li>Fecha & Hora</li>
                <li class="active">Detalles de la Reserva</li>
                <li>Confirmación</li>
                <li>Pago</li>
            </ul>
        </div>
        <div class="progress progress-xs">
            <div class="progress-bar" role="progressbar" aria-valuenow="66.64" aria-valuemin="0" aria-valuemax="100" style="width: 66.64%">
            </div>
        </div>
        <hr class="dotted">
        @include('parts.booking.referidopor')
        <div class="row">

            <div class="col-md-8">
                <div class="panel panel-primary-dark animated fadeInDown">
                    {!! FormFacade::open(array('route' => 'paypal.form.do'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    @if (count($errors)>0)
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                                        @if(Session::has('alert-' . $msg))

                                            <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="InputDz" name="InputDz" required style="display: none" value="{{$dz->id}}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Detalles de la Reserva</h2>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="InputPeople">
                                            {{ trans('bookings.qty') }}
                                        </label>
                                        <input type="text" disabled="disabled" class="form-control" value="{{ Session::get('people') }} Pasajeros">
                                        <input type="text" class="form-control" id="InputPeople" name="InputPeople" required style="display: none" value="{{ Session::get('people') }}">

                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="InputJump">Tipo de Salto</label>
                                        <input  type="text"
                                                name=""
                                                id="InputJump"
                                                class="form-control"
                                                value="{{ \App\Jump::find(Session::get('jump'))->description }}"
                                                disabled="disabled"
                                        >
                                        <input type="text" class="form-control" id="InputJump" name="InputJump" required style="display: none" value="{{ Session::get('jump') }}">
                                        <input type="text" class="form-control" id="InputJumpDeposit"required style="display: none" value="{{ \App\Jump::find(Session::get('jump'))->online_deposit }}">
                                        <input type="text" class="form-control" id="InputJumpPrice" required style="display: none" value="{{ \App\Jump::find(Session::get('jump'))->desired_price }}">
                                        <input type="text" class="form-control" id="InputJumpRegularPrice" required style="display: none" value="{{ \App\Jump::find(Session::get('jump'))->regular_price }}">
                                        @if(isset($ref))
                                            <input type="text" class="form-control" id="InputJumpReferralPrice" required style="display: none" value="{{ \App\Jump::find(Session::get('jump'))->referral_price }}">
                                        @else
                                            <input type="text" class="form-control" id="InputJumpReferralPrice" required style="display: none" value="0">
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="InputDate">{{ trans('bookings.date') }}</label>
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                            <input  type="text"
                                                    name="InputDate"
                                                    id="InputDate"
                                                    class="form-control"
                                                    placeholder="DD/MM/AAAA"
                                                    pattern="^(?:(?:31(\/|-|\.)(?:0?[13578]|1[02]))\1|(?:(?:29|30)(\/|-|\.)(?:0?[1,3-9]|1[0-2])\2))(?:(?:1[6-9]|[2-9]\d)?\d{2})$|^(?:29(\/|-|\.)0?2\3(?:(?:(?:1[6-9]|[2-9]\d)?(?:0[48]|[2468][048]|[13579][26])|(?:(?:16|[2468][048]|[3579][26])00))))$|^(?:0?[1-9]|1\d|2[0-8])(\/|-|\.)(?:(?:0?[1-9])|(?:1[0-2]))\4(?:(?:1[6-9]|[2-9]\d)?\d{2})$"
                                                    title="ejemplo: 27/12/2015"
                                                    value="{{ $date->format('d-m-Y') }}"
                                                    disabled="disabled"
                                                    required
                                            >
                                            <input  type="text"
                                                    name="InputDate"
                                                    id="InputDate"
                                                    class="form-control"
                                                    placeholder="DD/MM/AAAA"
                                                    pattern="^(?:(?:31(\/|-|\.)(?:0?[13578]|1[02]))\1|(?:(?:29|30)(\/|-|\.)(?:0?[1,3-9]|1[0-2])\2))(?:(?:1[6-9]|[2-9]\d)?\d{2})$|^(?:29(\/|-|\.)0?2\3(?:(?:(?:1[6-9]|[2-9]\d)?(?:0[48]|[2468][048]|[13579][26])|(?:(?:16|[2468][048]|[3579][26])00))))$|^(?:0?[1-9]|1\d|2[0-8])(\/|-|\.)(?:(?:0?[1-9])|(?:1[0-2]))\4(?:(?:1[6-9]|[2-9]\d)?\d{2})$"
                                                    title="ejemplo: 27/12/2015"
                                                    style="display: none;"
                                                    value="{{ $date->format('d-m-Y') }}"
                                                    required
                                            >
                                        </div>
                                        <!-- /.input group -->
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">

                                    <label for="InputHour">{{ trans('bookings.hour') }}</label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-clock-o"></i>
                                        </div>
                                        <input  type="text"
                                                name="InputHour"
                                                class="form-control"
                                                value="{{ $sc->hour }}"
                                                disabled="disabled"
                                        >
                                        <input  type="text"
                                                name="InputHour"
                                                id="InputHour"
                                                class="form-control"
                                                placeholder="DD/MM/AAAA"
                                                title="ejemplo: 27/12/2015"
                                                style="display: none;"
                                                value="{{ $sc->hour }}"
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Información</h2>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="InputName">{{ trans('bookings.bname') }}</label>
                                        <input type="text" class="form-control" id="InputName" name="InputName" required value="{{ old('InputName') }}">
                                    </div>
                                </div>
                                <div class="col-sm-12 col-lg-6">
                                    <div class="form-group">
                                        <label for="InputLastname">{{ trans('bookings.blastname') }}</label>
                                        <input type="text" class="form-control" id="InputLastname" name="InputLastname" value="{{ old('InputLastname') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="InputEmail">{{ trans('bookings.email') }}</label>
                                        <input type="email" class="form-control" id="InputEmail" placeholder="my@email.com" name="InputEmail" value="{{ old('InputEmail') }}" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="InputEmail_confirmation">{{ trans('bookings.email_confirmation') }}</label>
                                        <input type="email" class="form-control" id="InputEmail_confirmation" placeholder="my@email.com" name="InputEmail_confirmation" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="InputPhone">{{ trans('bookings.phone') }}</label>
                                        <input type="text" class="form-control" id="InputPhone" pattern="[0-9]{6,16}" title="Este Campo solo acepta numeros, minimo 6 y maximo 16"
                                               placeholder="5512345678" name="InputPhone"
                                               value="{{ old('InputPhone') }}"
                                               required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-12">
                                    <div class="form-group">
                                        <label for="InputPhone_confirmation">Confirmar Teléfono</label>
                                        <input type="text" class="form-control" id="InputPhone_confirmation" pattern="[0-9]{6,16}" title="Este Campo solo acepta numeros, minimo 6 y maximo 16"
                                               placeholder="5512345678" name="InputPhone_confirmation"
                                               required>
                                    </div>
                                </div>
                                <div class="col-xs-12">
                                    @if(isset($ref))
                                        <div class="radio">
                                            <input type="radio" name="InputPaymentOrg" id="InputPaymentOrgD" value="D" CHECKED="CHECKED" >
                                            <label for="InputPaymentOrgD">
                                                @if($dz->getPromoActive()!=null)
                                                    Pago Depósito - $ {{ \App\Jump::find(Session::get('jump'))->online_deposit }}.
                                                    <small>(Con acceso a promoción "Invita Amigos")</small>
                                                @else
                                                    Pago Depósito - $ {{ \App\Jump::find(Session::get('jump'))->online_deposit }}.
                                                @endif
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <input type="radio" name="InputPaymentOrg" id="InputPaymentOrgF" value="F" required="required">
                                            <label for="InputPaymentOrgF">
                                                @if($dz->getPromoActive()!=null)
                                                    Pago Anticipado ($ {{ \App\Jump::find(Session::get('jump'))->referral_price }})
                                                    <small>(Sin acceso a promoción "Invita Amigos")</small>
                                                @else
                                                    Pago Anticipado ($ {{ \App\Jump::find(Session::get('jump'))->referral_price }})
                                                @endif
                                            </label>
                                        </div>
                                    @else
                                        <div class="radio">
                                            <input type="radio" name="InputPaymentOrg" id="InputPaymentOrgD" value="D" CHECKED="CHECKED" >
                                            <label for="InputPaymentOrgD">
                                                @if($dz->getPromoActive()!=null)
                                                    Pago Depósito - $ {{ \App\Jump::find(Session::get('jump'))->online_deposit }} MXN.
                                                    <small>(Con acceso a promoción "Invita Amigos")</small>
                                                @else
                                                    Pago Depósito - $ {{ \App\Jump::find(Session::get('jump'))->online_deposit }} MXN.
                                                @endif
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <input type="radio" name="InputPaymentOrg" id="InputPaymentOrgF" value="F" required="required">
                                            <label for="InputPaymentOrgF">
                                                @if($dz->getPromoActive()!=null)
                                                    Pago Anticipado - $ {{ \App\Jump::find(Session::get('jump'))->regular_price }} MXN.
                                                    <small>(Sin acceso a promoción "Invita Amigos")</small>
                                                @else
                                                    Pago Anticipado - $ {{ \App\Jump::find(Session::get('jump'))->regular_price }} MXN.
                                                @endif
                                            </label>
                                        </div>
                                    @endif

                                </div>
                            </div>
                            @if(Session::get('people')>1)
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Datos del Grupo</h2>
                                </div>
                            </div>
                            <div class="row">
                                @for($i=2; $i<=Session::get('people');$i++)
                                    <div class="col-sm-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="InputNamePax{{$i}}">{{ trans('bookings.bname') }} Persona #{{$i}}</label>
                                            <input type="text" class="form-control" id="InputNamePax{{$i}}" name="InputNamePax{{$i}}" required="required" value="{{ old('InputNamePax'.$i) }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="InputLastPax{{$i}}">{{ trans('bookings.blastname') }} Persona #{{$i}}</label>
                                            <input type="text" class="form-control" id="InputLastPax{{$i}}" name="InputLastPax{{$i}}" required="required" value="{{ old('InputLastPax'.$i) }}">
                                        </div>
                                    </div>
                                    <div class="col-xs-12">
                                        @if(isset($ref))
                                            <div class="radio">
                                                <input type="radio" name="InputPayment{{$i}}" id="InputPayment{{$i}}D" value="D" checked="checked">
                                                <label for="InputPayment{{$i}}D">
                                                    @if($dz->getPromoActive()!=null)
                                                        Pago Depósito - $ {{ \App\Jump::find(Session::get('jump'))->online_deposit }}.
                                                        <small>(Con acceso a promoción "Invita Amigos")</small>
                                                    @else
                                                        Pago Depósito - $ {{ \App\Jump::find(Session::get('jump'))->online_deposit }}.
                                                    @endif

                                                </label>
                                            </div>
                                            <div class="radio">
                                                <input type="radio" name="InputPayment{{$i}}" id="InputPayment{{$i}}F" value="F" required="required">
                                                <label for="InputPayment{{$i}}F">
                                                    @if($dz->getPromoActive()!=null)
                                                        Pago Anticipado - $ {{ \App\Jump::find(Session::get('jump'))->referral_price }}.
                                                        <small>(Sin acceso a promoción "Invita Amigos")</small>
                                                    @else
                                                        Pago Anticipado - $ {{ \App\Jump::find(Session::get('jump'))->referral_price }}.
                                                    @endif
                                                </label>
                                            </div>
                                        @else
                                            <div class="radio">
                                                <input type="radio" name="InputPayment{{$i}}" id="InputPayment{{$i}}D" value="D" checked="checked">
                                                <label for="InputPayment{{$i}}D">
                                                    @if($dz->getPromoActive()!=null)
                                                        Pago Depósito - $ {{ \App\Jump::find(Session::get('jump'))->online_deposit }} MXN.
                                                        <small>(Con acceso a promoción "Invita Amigos")</small>
                                                    @else
                                                        Pago Depósito - $ {{ \App\Jump::find(Session::get('jump'))->online_deposit }} MXN.
                                                    @endif

                                                </label>
                                            </div>
                                            <div class="radio">
                                                <input type="radio" name="InputPayment{{$i}}" id="InputPayment{{$i}}F" value="F" required="required">
                                                <label for="InputPayment{{$i}}F">
                                                    @if($dz->getPromoActive()!=null)
                                                        Pago Anticipado - $ {{ \App\Jump::find(Session::get('jump'))->regular_price }}.
                                                        <small>(Sin acceso a promoción "Invita Amigos")</small>
                                                    @else
                                                        Pago Anticipado - $ {{ \App\Jump::find(Session::get('jump'))->regular_price }}.
                                                    @endif
                                                </label>
                                            </div>
                                        @endif
                                    </div>
                                @endfor
                            </div>
                            @endif
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Detalles del Pago</h2>
                                </div>
                            </div>
                            <div class="row" style="display: none;">
                                <div class="col-xs-12">
                                    <div class="checkbox">
                                        <input type="checkbox" name="InputTerms" id="CFS" value="CFS">
                                        <label for="CFS">
                                            Adquirir seguro para cambio de fecha de salto ($ 100 MXN) Válido por 1 cambio.
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="padding-left: 10px;padding-right: 10px;">
                                <div class="col-lg-12 col-sm-12 alert alert-success">
                                    <div class="row ">
                                        <div class="col-lg-6">
                                            <p class="">Total a Pagar en Línea:</p>
                                        </div>
                                        <div class="col-lg-6">
                                            <p class="" id="totalOnline">$ - Pesos</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <p class="">Total a Pagar en la Zona de Salto:</p>
                                        </div>
                                        <div class="col-lg-6">
                                            <p class="" id="totalDz">$ - Pesos</p>
                                        </div>
                                    </div>
                                </div>
                                @if($dz->getPromoActive()!=null)
                                <div class="col-lg-12 col-sm-12 alert alert-danger" id="showPromo">
                                    <div class="row">
                                        <div class="col-lg-12"  >
                                            <h4 style="margin-top: 5px;" class="text-center">INVITA AMIGOS</h4>
                                            <p class="text-center">
                                                Promoción Vigente
                                            </p>
                                            <hr class="dotted invite">
                                            <!--<h4 style="margin-top: 5px;" class="text-center">INVITA AMIGOS</h4>
                                            <p class="text-center">
                                                Promoción Vigente
                                            </p>-->
                                            <p class="">
                                                Aprovecha esta promoción y podrás cubrir hasta
                                                <span class="" id="totalDzPromo">$ - MXN</span> invitando amigos y
                                                cuando hagan su depósito con tu código de reserva, lo verás reflejado en tu cuenta.
                                                <strong>IMPORTANTE: </strong>Los invitados de tus amigos no bonifican a tu cuenta.
                                                <br>
                                                Fecha límite para que tus amigos hagan su depósito {{ \Carbon\Carbon::parse($date)->subDays(4)->format('d-m-Y') }}.
                                                <br>
                                                @if(\Carbon\Carbon::parse($date)->subDays(4)->diffInDays(\Carbon\Carbon::now())<10)
                                                    <span style="color: darkred;font-weight: bolder;">
                                                    Si te interesa aplicar esta promoción te recomendamos amplíes
                                                        la fecha de tu salto para que
                                                    tengas oportunidad de invitar amigos y que ellos puedan hacer su depósito en tiempo.
                                                    </span>
                                                    <br>
                                                @endif
                                                <hr class="dotted invite">

                                                Comunícate al <a href="tel:+525555178529">(55)5517.8529</a> para más información.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <h2>Condiciones de la Reserva</h2>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <p class="text-muted text-center">
                                        Por favor, indique que usted <span style="color: darkred;">ENTIENDE Y ESTA DE ACUERDO</span> con las siguientes condiciones.
                                    </p>
                                    <div class="form-group">
                                        <div class="checkbox">
                                            <input type="checkbox" name="InputTerms" id="IT5" value="IT5" required="required">
                                            <label for="IT5" id="LabelIT5">
                                                Entiendo que NO se admiten cambios en la Fecha de la Reserva.
                                            </label>
                                        </div>
                                        <div class="checkbox">
                                            <input type="checkbox" name="InputTerms" id="IT1" value="IT1" required="required">
                                            <label for="IT1">
                                                Entiendo que el depósito NO es reembolsable NI transferible.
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
                                                Entiendo que el peso límite es de 90 kg. <a href="{{route('referral.tandem.restrictions.height')}}">ver tabla de proporción Altura-Peso</a>
                                                (En caso de superar este limite comunícate directamente a nuestras oficinas).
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
                                            <input type="checkbox" name="InputTerms" id="IT7" value="IT7" required="required">
                                            <label for="IT7">
                                                He leído las políticas de restriciones para el Salto Tandem (<a href="{{ route('referral.tandem.restrictions') }}">ver aquí</a>)
                                            </label>
                                        </div>
                                        <div class="checkbox">
                                            <input type="checkbox" name="InputTerms" id="IT6" value="IT6" required="required">
                                            <label for="IT6">
                                                Acepto que debo firmar una carta responsiva al llegar a la zona de salto.
                                            </label>
                                        </div>
                                        @if($dz->getPromoActive()!=null)
                                            @if($dz->getPromoActive()->id==1 or $dz->getPromoActive()->id==2)
                                                <div class="checkbox">
                                                    <input type="checkbox" name="InputTerms" id="IT8" value="IT8" required="required">
                                                    <label for="IT8">
                                                        Entiendo que los invitados de mis amigos NO bonifican a mi cuenta.
                                                        <!--He leído las politicas de promoción de "Invita Amigos" (<a href="#">ver aquí</a>)-->
                                                    </label>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <div
                                            class="g-recaptcha"
                                            style="display: block;width: 50%;"
                                            data-sitekey="6Le-miQTAAAAABWiUrbRE_82-WfAUtR7eZMFb-Qx">

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="">
                                        <p class="text-danger">
                                            *{{ trans('bookings.checkdata') }}
                                        </p>
                                        <p class="text-success">
                                            **{{ trans('bookings.videodata') }}
                                            <a target="_blank" href="{{route('primersalto.multimedia')}}">
                                                {{ trans('bookings.videolink') }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 pull-left">
                                    <a href="{{ URL::previous() }}" class="btn btn-ar btn-block btn-flat btn-danger">
                                        <i class="fa fa-arrow-circle-left"></i>
                                    </a>
                                </div>
                                <div class="col-md-6 pull-right">
                                    <input type="submit" class="btn btn-ar btn-primary btn-block" value="Confirmar Reservación">
                                </div>
                            </div>
                        </div>
                    {!! FormFacade::close() !!}
                </div>
            </div>
            <div class="col-md-4">
                @include('pages.booking.layout.additional_data')
            </div>
        </div>
    </div>
    <div style="min-height: 100px;">
    </div>

@endsection

@section('customscripts')

    <style>
        hr.invite {
            display: block;
            border-top: 1px solid black;
            margin: 0;
        }
        .alert-danger hr{
            border-top-color: #d9534f;
        }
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
        @if($dz->id==2)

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

        @elseif($dz->id==3)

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

        @endif
    </style>

    <script>
        $( document ).ready(function() {
            var persons = $("#InputPeople").val();
            var priceSalto = $("#InputJumpPrice").val();
            var priceSaltoRegular = $("#InputJumpRegularPrice").val();
            var deposSalto = $("#InputJumpDeposit").val();

            var checked = (document.getElementById("CFS").checked == true) ? 100 : 0;

            if(persons>1) {
                var counter = 0;
                var counterDz = 0;
                var org = $('input:radio[name=InputPaymentOrg]:checked');
                if(org.val() == "D"){
                    counter+= parseInt(deposSalto);
                    counterDz+= parseInt(priceSaltoRegular-deposSalto);
                } else if(org.val() == "F") {
                    counter+= parseInt(priceSalto);
                }
                for(i=persons;i>0;i--){
                    var pax = $('input:radio[name=InputPayment'+i+']:checked');
                    if (pax.val() == "D") {
                        counter+=parseInt(deposSalto);
                        counterDz+= parseInt(priceSaltoRegular-deposSalto);
                    }
                    else if (pax.val() == "F") {
                        counter+=parseInt(priceSalto);
                    }
                }
                $('#totalOnline').html('<h3> $ '+counter+' Pesos</h3>');
                $('#totalDz').html('<h3> $ '+counterDz+' Pesos</h3>');
                $('#totalDzPromo').html(' $ '+counterDz+' Pesos');
            } else {
                if ($('input:radio[name=InputPaymentOrg]:checked').val() == 'D') {
                    $('#totalOnline').html('<h3> $ '+deposSalto+' Pesos</h3>');
                    $('#totalDz').html('<h3> $ '+(priceSaltoRegular-deposSalto)+' Pesos</h3>');
                    $('#totalDzPromo').html(' $ '+(priceSaltoRegular-deposSalto)+' Pesos');
                }
                else if ($('input:radio[name=InputPaymentOrg]:checked').val() == 'F') {
                    $('#totalOnline').html('<h3> $ '+priceSalto+' Pesos</h3>');
                    $('#totalDz').html('<h3> $ 0 Pesos</h3>');
                    $('#totalDzPromo').html(' $ 0 Pesos');
                }
            }


        });

        $('#InputJump').change(function(){
            var qty = $('#InputPeople').val();
            var jumpid = $(this).val();

            $.ajax({url: "http://localhost:8000/admin/api/v1/jumps/"+jumpid,
                success: function(result){

                    if(result!=null){
                        $('#dep-can').html(qty);
                        $('#dep-tot').html(qty*500);
                        $('#com-can').html(qty);
                        $('#com-tot').html(qty*(result.desired_price));
                    } else {
                        $('#dep-can').html(String(result.desired_price));
                    }
                },
                error: function(result){

                }
            });
        });

        $('#InputPeople').change(function(){
            var jumpid = $('#InputJump').val();
            var qty = $(this).val();

            $.ajax({url: "http://localhost:8000/admin/api/v1/jumps/"+jumpid,
                success: function(result){

                    if(result!=null){
                        $('#dep-can').html(qty);
                        $('#dep-tot').html(qty*500);
                        $('#com-can').html(qty);
                        $('#com-tot').html(qty*(result.desired_price));
                    } else {
                        $('#dep-can').html($qty);
                        $('#dep-tot').html(qty*500);
                    }
                },
                error: function(result){
                    $('#dep-can').html(qty);
                    $('#dep-tot').html(qty*500);
                }
            });
        });

        $('#CFS').change(function() {
            if(document.getElementById("CFS").checked == true) {
                document.getElementById("IT5").checked = false;
                $('#LabelIT5').html('Entiendo que solo se admiten cambios en la reserva hasta 48 Horas antes de la fecha indicada del salto');
            } else {
                document.getElementById("IT5").checked = false;
                $('#LabelIT5').html('Entiendo que NO se admiten cambios en la Fecha de la Reserva.');
            }
        });

        $(document).ready(function() {
            $('input:radio').change(function() {

                var persons = $("#InputPeople").val();
                var priceSalto = $("#InputJumpPrice").val();
                var deposSalto = $("#InputJumpDeposit").val();
                var priceSaltoRegular = $("#InputJumpRegularPrice").val();
                var priceSaltoReferral = $("#InputJumpReferralPrice").val();

                $('#showPromo').show();
                if(persons>1) {
                    var counter = 0;
                    var counterDz = 0;
                    var org = $('input:radio[name=InputPaymentOrg]:checked');
                    if(org.val() == "D"){
                        counter+= parseInt(deposSalto);
                        if(priceSaltoReferral!=0){
                            counterDz+= parseInt(priceSaltoReferral-deposSalto);
                        }else{
                            counterDz+= parseInt(priceSaltoRegular-deposSalto);
                        }
                        $('#IT8').show();
                    } else if(org.val() == "F") {
                        if(priceSaltoReferral!=0){
                            counter+=parseInt(priceSaltoReferral);
                        } else {
                            counter+=parseInt(priceSaltoRegular);
                        }
                        $('#IT8').hide();
                    }

                    for(i=persons;i>0;i--){
                        var pax = $('input:radio[name=InputPayment'+i+']:checked');
                        if (pax.val() == "D") {
                            counter+=parseInt(deposSalto);
                            counterDz+= parseInt(priceSaltoRegular-deposSalto);
                            $('#IT8').show();
                        }
                        else if (pax.val() == "F") {
                            if(priceSaltoReferral!=0){
                                counter+=parseInt(priceSaltoReferral);
                            } else {
                                counter+=parseInt(priceSaltoRegular);
                            }
                            $('#IT8').hide();
                        }
                    }

                    $('#totalOnline').html('<h3> $ '+counter+' MXN</h3>');
                    $('#totalDz').html('<h3> $ '+counterDz+' MXN</h3>');
                    $('#totalDzPromo').html('$ '+counterDz+' MXN');
                    if(counterDz==0){
                        $('#showPromo').hide();
                    }
                } else {
                    if (this.value == 'D') {
                        $('#totalOnline').html('<h3> $ '+deposSalto+' MXN</h3>');
                        $('#totalDz').html('<h3> $ '+(priceSaltoRegular-deposSalto)+' MXN</h3>');
                        $('#totalDzPromo').html('$ '+(priceSaltoRegular-deposSalto)+' MXN');
                    }
                    else if (this.value == 'F') {
                        if(priceSaltoReferral!=0){
                            $('#totalOnline').html('<h3> $ '+priceSaltoReferral+' MXN</h3>');
                            $('#totalDz').html('<h3> $ 0 MXN</h3>');
                            $('#totalDzPromo').html('$ 0 MXN');
                        } else {
                            $('#totalOnline').html('<h3> $ '+priceSaltoRegular+' MXN</h3>');
                            $('#totalDz').html('<h3> $ 0 MXN</h3>');
                            $('#totalDzPromo').html('$ 0 MXN');
                        }
                        $('#showPromo').hide();
                    }
                }

            });
        });
    </script>
@endsection