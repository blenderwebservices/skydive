<?php use Collective\Html\FormFacade; ?>


@extends('layouts.bookings')

@section('title', 'Reservación en Línea - Selección de Salto')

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
        <div class="container">
            <ul class="progressbar">
                <li>Tipo de Salto</li>
                <li>Cantidad de Personas</li>
                <li>Fecha & Hora</li>
                <li>Detalles de la Reserva</li>
                <li>Confirmación</li>
                <li class="active">Pago</li>
            </ul>
        </div>
        <div class="progress progress-xs">
            <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
            </div>
        </div>
        <hr class="dotted">
        <div class="row">
            <div class="col-md-8 col-md-offset-2 col-xs-12">
                <form method="GET" action="{{ route('paypal.proceed',['bookings'=>0]) }}">
                    <div class="panel panel-primary-dark animated fadeInDown">
                        <div class="panel-body">
                            <h3 class="text-center" >Detalles</h3>
                            <div class="row">
                                <div class="col-lg-6 col-sm-12 text-right">Confirmation Code</div>
                                <div class="col-lg-6 col-sm-12">
                                    @if(isset($b))
                                        {{ $b->code }}
                                    @else
                                        {{ $sb['code'] }}
                                    @endif
                                </div>

                                <div class="col-lg-6 col-sm-12 text-right">Zona de Salto</div>
                                <div class="col-lg-6 col-sm-12">
                                    @if(isset($b))
                                        {{ $b->dropzone->name }}
                                    @else
                                        {{ \App\Dropzone::find($sb['dropzone'])->name }}
                                    @endif
                                </div>
                                <div class="col-lg-6 col-sm-12 text-right">Tipo de Salto</div>
                                <div class="col-lg-6 col-sm-12">
                                    @if(isset($b))
                                        {{ $b->getJump()->description }}
                                    @else
                                        {{ \App\Jump::find($sb['jump_id'])->description }}
                                    @endif
                                </div>
                                <div class="col-lg-6 col-sm-12 text-right">Fecha de Salto</div>
                                <div class="col-lg-6 col-sm-12">
                                    @if(isset($b))
                                        {{ $b->jump_date }}
                                    @else
                                        {{ $sb['jump_date'] }}
                                    @endif
                                </div>
                                <div class="col-lg-6 col-sm-12 text-right">Hora de Salto</div>
                                <div class="col-lg-6 col-sm-12">
                                    @if(isset($b))
                                        {{ $b->jump_time }}
                                    @else
                                        {{ $sb['jump_time'] }}
                                    @endif
                                </div>
                            </div>
                            @if($sb['people']>=1)
                                <div class="row">
                                    <div class="col-lg-2 text-right"># 1</div>
                                    <div class="col-lg-4 text-center">{{ $sb['org_firstname']." ".$sb['org_lastname'] }}</div>
                                    <div class="col-lg-6 text-success">
                                        a pagar
                                        @if($sb['org_payment']=='D')
                                            depósito de $ {{ \App\Jump::find($sb['jump_id'])->online_deposit }} Pesos
                                        @else
                                            salto de $ {{ \App\Jump::find($sb['jump_id'])->desired_price }} Pesos
                                        @endif
                                    </div>
                                    @for($i=2;$i<=$sb['people'];$i++)
                                        <div class="col-lg-2 text-right"># {{ $i }}</div>
                                        <div class="col-lg-4 text-center">{{ $sb['name_pax'.$i]." ".$sb['last_pax'.$i] }}</div>
                                        <div class="col-lg-6 text-success">
                                            a pagar
                                            @if($sb['paym_pax'.$i]=='D')
                                                depósito de $ {{ \App\Jump::find($sb['jump_id'])->online_deposit }} Pesos
                                            @else
                                                salto de $ {{ \App\Jump::find($sb['jump_id'])->desired_price }} Pesos
                                            @endif
                                        </div>
                                    @endfor
                                </div>
                            @endif

                        </div>

                    </div>
                </form>
            </div>
        </div>
        <!--
        -->
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2 col-xs-12">
                <h3 class="text-center">Datos de la Tarjeta de Crédito/Débito</h3>
                @if(isset($b))
                <form method="post" id="pay" name="pay"  class="form-horizontal" role="form" action="{{ route('online.step.six.post',[$b->dropzone->id]) }}">
                @else
                <form method="post" id="pay" name="pay"  class="form-horizontal" role="form" action="{{ route('online.step.six.post',[$sb['dropzone']]) }}">
                @endif
                    {{ csrf_field() }}
                    <input type="hidden" name="token_id" id="token_id">
                    <fieldset>
                        <div class="form-group">
                            <label for="cardholderName" class="col-sm-4 control-label">Nombre del titular de la tarjeta: <span>*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="cardholderName" data-checkout="cardholderName" placeholder="" data-openpay-card="holder_name"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email" class="col-sm-4 control-label">Correo electrónico del titular <span>*</span></label>
                            <div class="col-sm-8">
                                @if(isset($b))
                                    <input id="email" class="form-control" name="email" value="{{ $b->org_email }}" type="email" placeholder="email@email.com" />
                                @else
                                    <input id="email" class="form-control" name="email" value="{{ $sb['org_email'] }}" type="email" placeholder="email@email.com" />
                                @endif
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="cardNumber" class="col-sm-4 control-label">Numero de tarjeta: <span>*</span></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="cardNumber" data-checkout="cardNumber" placeholder="4509 9535 6623 3704" data-openpay-card="card_number"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputTypeJ" class="col-sm-4 control-label text-muted"></label>
                            <div class="col-sm-8" id="inputTypeJ">
                                <input type="text" class="form-control" id="paymentMethodDisplayer" value="" placeholder="Tipo de Tarjeta" disabled>
                                <input type="text" class="form-control" id="paymentMethodId" name="paymentMethodId" style="display: none;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="securityCode" class="col-sm-4 control-label">Código de seguridad (CVV)
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="securityCode" data-checkout="securityCode" placeholder="123" data-openpay-card="cvv2"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"  for="cardExpirationMonth">Expiration Month & Year: <span>*</span></label>
                            <div class="col-sm-8">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <select id="cardExpirationMonth" class="form-control" data-checkout="cardExpirationMonth" data-openpay-card="expiration_month">
                                            <option value="1">01</option>
                                            <option value="2">02</option>
                                            <option value="3">03</option>
                                            <option value="4">04</option>
                                            <option value="5">05</option>
                                            <option value="6">06</option>
                                            <option value="7">07</option>
                                            <option value="8">08</option>
                                            <option value="9">09</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <select id="cardExpirationYear" class="form-control" data-checkout="cardExpirationYear" data-openpay-card="expiration_year">
                                            <option value="2017">2017</option>
                                            <option value="2018">2018</option>
                                            <option value="2019">2019</option>
                                            <option value="2020">2020</option>
                                            <option value="2021">2021</option>
                                            <option value="2022">2022</option>
                                            <option value="2023">2023</option>
                                            <option value="2024">2024</option>
                                            <option value="2025">2025</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="form-group" style="display: none">
                            <label class="col-sm-4 control-label" for="docType">Document type:</label>
                            <div class="col-sm-8">
                                <select id="docType" class="form-control" data-checkout="docType">

                                </select>
                            </div>
                        </div>

                        <div class="form-group" style="display: none">
                            <label class="col-sm-4 control-label" for="docNumber">Document number:</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="docNumber" data-checkout="docNumber" placeholder="12345678" />
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-xs-8 text-right">
                                        <h4>Total</h4>
                                    </div>
                                    <div class="col-xs-4 text-left">
                                        @if(isset($b))
                                        @else
                                            <h4>$ {{ $sb['total_payment'] }} MXN</h4>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-6 pull-right">
                                <a id="pay-button" class="btn btn-flat btn-primary btn-block">Procesar Pago<a/>
                            </div>
                        </div>

                    </fieldset>
                </form>
            </div>
        </div>
    </div>
    <div style="min-height: 100px;">

    </div>
@endsection

@section('customscripts')
    <script src="https://secure.mlstatic.com/sdk/javascript/v1/mercadopago.js"></script>
    <script type="text/javascript" src="https://openpay.s3.amazonaws.com/openpay.v1.min.js"></script>
    <script type='text/javascript' src="https://openpay.s3.amazonaws.com/openpay-data.v1.min.js"></script>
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

    <script>
        function addEvent(el, eventName, handler){
            if (el.addEventListener) {
                el.addEventListener(eventName, handler, false);
            } else if (el.attachEvent) {
                el.attachEvent("on" + eventName, handler);
            } else {
                el["on" + eventName] = handler;
            }
        }

        function typeOfCard(typeString){
            switch (typeString){
                case "debvisa":
                    return "VISA";
                case "debmaster":
                    return "MASTER";
                case "visa":
                    return "VISA";
                case "master":
                    return "MASTER";
                case "amex":
                    return "AMERICAN EXPRESS";
            }
        }

        function getBin() {
            var ccNumber = document.querySelector('input[data-checkout="cardNumber"]');
            return ccNumber.value.replace(/[ .-]/g, '').slice(0, 6);
        }

        function guessingPaymentMethod(event) {
            var bin = getBin();

            if (event.type == "keyup") {
                if (bin.length >= 6) {
                    Mercadopago.getPaymentMethod({
                        "bin": bin
                    }, setPaymentMethodInfo);
                }
            } else {
                setTimeout(function() {
                    if (bin.length >= 6) {
                        Mercadopago.getPaymentMethod({
                            "bin": bin
                        }, setPaymentMethodInfo);
                    }
                }, 100);
            }
        }

        function setPaymentMethodInfo(status, response) {
            if (status == 200) {
                // do somethings ex: show logo of the payment method
                var pmField = document.querySelector('input[id=paymentMethodDisplayer]');
                pmField.setAttribute('value',typeOfCard(response[0].id));

                var form = document.querySelector('#pay');
                if (document.querySelector("input[name=paymentMethodId]") == null) {
                    var paymentMethod = document.createElement('input');
                    paymentMethod.setAttribute('name', "paymentMethodId");
                    paymentMethod.setAttribute('type', "hidden");
                    paymentMethod.setAttribute('value', response[0].id);

                    form.appendChild(paymentMethod);
                } else {
                    document.querySelector("#paymentMethodId").setAttribute('value',response[0].id);
                }
            }
        }

        function doPay(event){
            event.preventDefault();
            if(!doSubmit){
                var $form = document.querySelector('#pay');

                Mercadopago.createToken($form, sdkResponseHandler); // The function "sdkResponseHandler" is defined below

                return false;
            }
        }


        function sdkResponseHandler(status, response) {
            if (status != 200 && status != 201) {
                alert("verify filled data");
            } else {

                var form = document.querySelector('#pay');

                var card = document.createElement('input');
                card.setAttribute('name', "token");
                card.setAttribute('type', "hidden");
                card.setAttribute('value', response.id);
                form.appendChild(card);

                //alert("About to submit form: " + JSON.stringify(response));
                doSubmit = true;
                form.submit();
            }
        }

        /*-------------------Open pay section Init-------------------*/

        function sucess_callbak(response) {
            var token_id = response.data.id;
            $('#token_id').val(token_id);
            doSubmit = true;
            $('#pay').submit();
        }

        function error_callbak(response) {
            var desc = response.data.description != undefined ? response.data.description : response.message;
            alert("ERROR [" + response.status + "] " + desc);
        }

        function openpayDoPay(event){
            event.preventDefault();
            if(!doSubmit){
                OpenPay.token.extractFormAndCreate('pay', sucess_callbak, error_callbak);
            }
        }

        /*-------------------Open pay section Finish-------------------*/

        $(document).ready(function() {
            Mercadopago.setPublishableKey("APP_USR-70426966-42a2-49dc-a954-06f42ac95a9c");

            /*-------------------Open pay section Init-------------------*/

            OpenPay.setId('mk7e0z5xras6v7qblvuo');
            OpenPay.setApiKey('pk_d884a8ace1514b91b05ed0c21c6bae1f');
            OpenPay.setSandboxMode(true);
            //Se genera el id de dispositivo
            var deviceSessionId = OpenPay.deviceData.setup("pay", "device_session_id");

            /*-------------------Open pay section Finish-------------------*/

            var cardField = document.querySelector("#cardNumber");
            addEvent( cardField, 'change', guessingPaymentMethod);
            addEvent( cardField, 'keyup', guessingPaymentMethod);

            doSubmit = false;
            var form = document.querySelector("#pay");
            addEvent(form,'submit',doPay);

        });
    </script>
@endsection