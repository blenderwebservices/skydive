<?php use Collective\Html\FormFacade; ?>


@extends('layouts.bookings')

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
        <!--
        -->
        <div class="row">
            <div class="col-sm-8 col-sm-offset-2 col-xs-12">
                @if(isset($b))
                <form method="post" id="pay" class="form-horizontal well" name="pay" role="form" action="{{ route('online.step.six.post',[$b->dropzone->id]) }}">
                @else
                <form method="post" id="pay" class="form-horizontal well" name="pay" role="form" action="{{ route('online.step.six.post',[$sb['dropzone']]) }}">
                @endif
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-xs-6 set-right">Zona de Salto</div>
                        <div class="col-xs-6 set-left">
                            @if(isset($b))
                                {{ $b->dropzone->name }}
                            @else
                                {{ \App\Dropzone::find($sb['dropzone'])->name }}
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-6 set-right">Tipo de Salto</div>
                        <div class="col-xs-6 set-left">
                            @if(isset($b))
                                {{ $b->getJump()->description }}
                            @else
                                {{ \App\Jump::find($sb['jump_id'])->description }}
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-6 set-right"></div>
                        <div class="col-xs-6 set-left">
                            @if(isset($b))
                                {{ $b->customers->count() }}
                                @if($b->customers->count()==1)
                                    persona
                                @else
                                    personas
                                @endif
                            @else
                                {{ $sb['people'] }}
                                @if($sb['people']==1)
                                    persona
                                @else
                                    personas
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-6 set-right">
                            A Nombre de
                        </div>
                        <div class="col-xs-6 set-left">
                            @if(isset($b))
                                {{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name }}
                            @else
                                {{ $sb['org_firstname'] }} {{ $sb['org_lastname'] }}
                            @endif
                        </div>
                    </div>
                    <div class="col-xs-12 text-center">
                        <h3>Seleccione una opción de pago:</h3>
                    </div>
                    <div class="col-xs-12">
                        <div class="row">
                            <div class="col-xs-6">
                                <div class="form-check text-center">
                                    <label class="form-check-label">
                                        <input class="form-check-input" type="radio" name="paymentSelection" value="DEPOSIT" checked>
                                        $ {{ number_format($jump->online_deposit * $sb['people'],0,'.',',') }} MXN
                                        <br />
                                        <h5 class="text-muted" style="margin:0; padding:0;">
                                            Pago de Anticipo
                                        </h5>
                                        <span class="text-muted" style="font-size: 1rem">
                                            ($ {{ number_format($jump->online_deposit,0,'.',',') }} MXN c/u)
                                        </span>
                                    </label>
                                </div>
                            </div>

                            @if(($jump->desired_price * $sb['people']) < $maxPaymentLimit)
                                <div class="col-xs-6">
                                    <div class="form-check text-center">
                                        <label class="form-check-label">
                                            <input class="form-check-input" type="radio" name="paymentSelection" value="TOTAL">
                                            @if($budgetCustomPrice == null)
                                                $ {{ number_format($jump->desired_price * $sb['people'],0,'.',',') }} MXN
                                            @else
                                                $ {{ number_format($budgetCustomPrice * $sb['people'],0,'.',',') }} MXN
                                            @endif
                                            <br />
                                            <h5 class="text-muted" style="margin:0; padding:0;">
                                                Pago Total
                                            </h5>
                                            <span class="text-muted" style="font-size: 1rem">
                                                @if($budgetCustomPrice == null)
                                                    $ {{ number_format($jump->desired_price,0,'.',',') }} MXN
                                                @else
                                                    $ {{ number_format($budgetCustomPrice,0,'.',',') }} MXN
                                                @endif
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            @else
                                <div class="col-xs-6">
                                    <div class="form-check text-center">
                                        <label class="form-check-label">
                                            @if($budgetCustomPrice == null)
                                                $ {{ number_format($jump->desired_price * $sb['people'],0,'.',',') }} MXN
                                            @else
                                                $ {{ number_format($budgetCustomPrice,0,'.',',') }} MXN
                                            @endif
                                            <br />
                                            <h5 class="text-muted" style="margin:0; padding:0;">
                                                Pago Total
                                            </h5>
                                            <span class="text-muted" style="font-size: 1rem">
                                                Para Montos mayores a {{ $maxPaymentLimit }} MXN por favor comuniquese con nostros.
                                            </span>

                                        </label>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 text-center">
                            <p class="text-muted" style="color: red">
                                * Es necesario que se presente el titular de la tarjeta el día del salto con identificación oficial y la tarjeta que se será utilizada para el pago *
                            </p>
                        </div>
                    </div>
                    <hr class="payment-separation" />
                    <fieldset>
                        <input type="hidden" name="token_id" id="token_id">
                        <div class="form-group">
                            <div class="col-sm-8 col-sm-offset-2">
                                <label for="cardholderName">Nombre (así como aparece en la tarjeta)</label>
                                <input type="text" class="form-control" id="cardholderName" name="cardholderName" data-openpay-card="holder_name" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-8 col-sm-offset-2">
                                <label for="cardNumber">Número de la tarjeta</label>
                                <input type="text" class="form-control" id="cardNumber" data-checkout="cardNumber" placeholder="4509 9535 6623 3704" data-openpay-card="card_number" required/>
                            </div>
                        </div>
                        <div class="form-group" id="msiSelector" style="display:none">
                            <div class="col-sm-8 col-sm-offset-2">
                                <label >Mensualidades</label>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <input class="form-check-input" type="text" id="paymentPlanCard" name="paymentPlanCard" style="display:none">
                                        @foreach ($options as $option)
                                            <select id="paymentPlan_{{$option->cardType}}" name="paymentPlan_{{$option->cardType}}" class="form-control">
                                                @foreach ($option->paymentType as $pt)
                                                    <option value="{{$pt->payments}}">{{$pt->payments > 1 ? $pt->payments.' Meses sin Intereses **' : 'Pago de Contado'}}</option>
                                                @endforeach
                                            </select>
                                        @endforeach
                                    </div>
                                    <div class="col-sm-12">
                                        <p id="descMSI" class="text-muted text-center" style="color: darkred;"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-8 col-sm-offset-2">
                                <label for="securityCode">Código de seguridad (CVV)</label>
                                <input type="text" class="form-control" id="securityCode" data-checkout="securityCode" placeholder="123" data-openpay-card="cvv2" required/>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-8 col-sm-offset-2">
                                <label for="cardExpirationMonth">Fecha de expiración</label>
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
                                            <option value="19">2019</option>
                                            <option value="20">2020</option>
                                            <option value="21">2021</option>
                                            <option value="22">2022</option>
                                            <option value="23">2023</option>
                                            <option value="24">2024</option>
                                            <option value="25">2025</option>
                                            <option value="25">2026</option>
                                            <option value="25">2027</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-8 col-sm-offset-2">
                                <span>Transacciones realizadas vía:</span>
                                <img src="{{ asset('img/openpay/openpay.png') }}" alt="openpay logo img">
                            </div>
                            <div class="col-sm-8 col-sm-offset-2" style="padding: 2rem 0">
                                <a id="pay-button" class="btn btn-flat btn-primary btn-block lead">
                                    <i class="fa fa-lock" aria-hidden="true"></i>
                                    <span id="payment-text">Pagar</span>
                                </a>
                            </div>
                        </div>
                    </fieldset>
                    <div class="form-group">
                        <div class="col-sm-8 col-sm-offset-2" style="display:flex; flex-direction:row; justify-content: center; ">
                            <img src="{{ asset('img/openpay/security.png') }}" alt="security img">
                            <p style="margin: 0; padding-left: 1rem;">Tus pagos se ejecutan de forma segura con encriptación de 256 bits.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <p>Tarjetas de crédito</p>
                            <img class="img-responsive" src="{{ asset('img/openpay/cards1.png') }}" alt="Tarjetas de crédito img">
                        </div>
                        <div class="col-sm-8">
                            <p>Tarjetas de débito</p>
                            <img class="img-responsive" src="{{ asset('img/openpay/cards2.png') }}" alt="Tarjetas de crédito img">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div style="min-height: 100px;"></div>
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
        .mastercard {
            background-image:url("{{ asset('img/openpay/mastercard.png') }}");
            background-repeat: no-repeat;
            background-position: 98% 50%;
            background-size: 45px;
        }
        .visa {
            background-image:url("{{ asset('img/openpay/visa.png') }}");
            background-repeat: no-repeat;
            background-position: 98% 50%;
            background-size: 45px;
        }
        .visa-electron {
            background-image:url("{{ asset('img/openpay/visa-electron.png') }}");
            background-repeat: no-repeat;
            background-position: 98% 50%;
            background-size: 45px;
        }
        .american {
            background-image:url("{{ asset('img/openpay/american.png') }}");
            background-repeat: no-repeat;
            background-position: 98% 50%;
            background-size: 45px;
        }
        .diners {
            background-image:url("{{ asset('img/openpay/diners.png') }}");
            background-repeat: no-repeat;
            background-position: 98% 50%;
            background-size: 45px;
        }
        .discover {
            background-image:url("{{ asset('img/openpay/discover.png') }}");
            background-repeat: no-repeat;
            background-position: 98% 50%;
            background-size: 45px;
        }
        .jcb {
            background-image:url("{{ asset('img/openpay/jcb.png') }}");
            background-repeat: no-repeat;
            background-position: 98% 50%;
            background-size: 45px;
        }

        .set-right{
            text-align: right;
            font-weight: bolder;
        }
        .set-left{
            text-align: left;
        }
    </style>

<script>
        let globalCardType;
        let globalPaymentSelection;

        $('input[type=radio][name=paymentSelection]').change(handlePaymentSelection);

        $('#paymentPlan_visa-master').change(updatePaymentOptionsForVisa);
        $('#paymentPlan_amex').change(updatePaymentOptionsForAmex);

        function handlePaymentSelection() {
            globalPaymentSelection = $('input[type=radio][name=paymentSelection]:checked').val();
            updateAmounts();
        }

        function updateAmounts() {
            if (!globalCardType) {
                updateSubmitText();
            } else {
                displayCorrectMSI(globalCardType);
            }
        }

        function hasClass(el, className) {
            if (el.classList)
                return el.classList.contains(className)
            else
                return !!el.className.match(new RegExp('(\\s|^)' + className + '(\\s|$)'))
        }

        function addClass(el, className) {
            if (el.classList)
                el.classList.add(className)
            else if (!hasClass(el, className)) el.className += " " + className
        }

        function removeClass(el, className) {
            if (el.classList)
                el.classList.remove(className)
            else if (hasClass(el, className)) {
                var reg = new RegExp('(\\s|^)' + className + '(\\s|$)')
                el.className=el.className.replace(reg, ' ')
            }
        }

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
                case "Mastercard":
                    return "mastercard";
                case "Visa":
                    return "visa";
                case "Visa Electron":
                    return "visa-electron";
                case "American Express":
                    return "american";
                case "Diners Club Carte Blanche":
                    return "diners";
                case "Discover":
                    return "discover";
                case "JCB":
                    return "jcb";
                default:
                    return "none";
            }
        }

        function getCardNumber() {
            var ccNumber = document.querySelector('input[data-checkout="cardNumber"]');
            return ccNumber.value.replace(/[ .-]/g, '')
        }

        function guessingPaymentMethod(event) {
            var cardNumber = getCardNumber()
            var cardNumberInput = document.getElementById('cardNumber')
            var typeCard
            var cardClass

            cardNumberInput.setAttribute('class', 'form-control')

            if (event.type == "keyup") {
                if (cardNumber.length >=6) {
                    typeCard = OpenPay.card.cardType(cardNumber);
                    var cardClass = typeOfCard(typeCard);
                    addClass(cardNumberInput, cardClass);
                    globalCardType = typeCard;
                }

                if (cardNumber.length === 0) {
                    globalCardType = undefined;
                }
                updateAmounts();
            } else {
                setTimeout(function() {
                    if (cardNumber.length >=6) {
                        typeCard = OpenPay.card.cardType(cardNumber)
                        var cardClass = typeOfCard(typeCard)
                        addClass(cardNumberInput,cardClass)
                        globalCardType = typeCard;
                    }
                    if (cardNumber.length === 0) {
                        globalCardType = undefined;
                    }
                    updateAmounts();
                }, 100);
            }
        }

        function sucess_callbak(response) {
            var token_id = response.data.id;
            $('#token_id').val(token_id);
            doSubmit = true;
            $('#pay').submit();
        }

        function error_callbak(response) {
            var desc = response.data.description != undefined ? response.data.description : response.message;
            alert("ERROR [" + response.status + "] " + desc);
            $("#pay-button").prop("disabled", false);
        }

        function openpayDoPay(event){
            event.preventDefault();
            if(!doSubmit){
                $("#pay-button").prop("disabled", true);
                OpenPay.token.extractFormAndCreate('pay', sucess_callbak, error_callbak);
            }
        }

        $(document).ready(function() {
            // PRODUCTION DATA
            OpenPay.setId('m2ebhc55gei4camqqsmp');
            OpenPay.setApiKey('pk_b6b39458ae2a47c9b22617239668f24d');
            var sandbox = false;

            // SANDBOX DATA
            // OpenPay.setId('mk7e0z5xras6v7qblvuo');
            // OpenPay.setApiKey('pk_d884a8ace1514b91b05ed0c21c6bae1f');
            // var sandbox = true;

            OpenPay.setSandboxMode(sandbox);

            //Se genera el id de dispositivo
            var deviceSessionId = OpenPay.deviceData.setup("pay", "device_session_id");

            var flashMessage = document.getElementById('flashMessage');
            var pay = document.getElementById('pay');
            pay.appendChild(flashMessage)
            pay.insertBefore(flashMessage, pay.childNodes[0]);

            var cardField = document.getElementById('cardNumber');
            addEvent( cardField, 'change', guessingPaymentMethod);
            addEvent( cardField, 'keyup', guessingPaymentMethod);

            doSubmit = false;

            var payButton = document.querySelector("#pay-button")
            addEvent(payButton, 'click', openpayDoPay)

            updatePaymentOptions('#paymentPlan_visa-master');
        });

        function displayCorrectMSI(cardType) {
            if (cardType === 'American Express') {
                return updatePaymentOptionsForAmex();
            }

            if (cardType === 'Visa' || cardType === 'Mastercard') {
                return updatePaymentOptionsForVisa();
            }
        }

        function updatePaymentOptionsForVisa() {
            $('#paymentPlan_amex').hide();
            $('#paymentPlan_visa-master').show();
            $('#paymentPlanCard').val('paymentPlan_visa-master');
            updatePaymentOptions('#paymentPlan_visa-master')
        }

        function updatePaymentOptionsForAmex() {
            $('#paymentPlan_visa-master').hide();
            $('#paymentPlan_amex').show();
            $('#paymentPlanCard').val('paymentPlan_amex');
            updatePaymentOptions('#paymentPlan_amex');
        }

        function updatePaymentOptions (msiSelector) {
            updatePaymentText(msiSelector);
            updateMSI(msiSelector);
        }

        function updateMSI(msiSelector){
            if (typeof msiSelector !== 'string') {
                return;
            }

            const total = {!! ($budgetCustomPrice == null) ? $jump->desired_price * $sb['people'] : $budgetCustomPrice * $sb['people'] !!};
            const deposit = {!! $jump->online_deposit * $sb['people'] !!};
            const selection = $('input[type=radio][name=paymentSelection]:checked').val();
            const amount = (selection === 'TOTAL') ? total : deposit;

            const months = $(msiSelector).val();
            const rawOptions = {!! json_encode($options) !!};
            const paymentOptions = msiSelector.includes('amex') ? rawOptions.find((option) => option.cardType === 'amex').paymentType : rawOptions.find((option) => option.cardType === 'visa-master').paymentType ;
            const msiOption = paymentOptions.find((paymentOption) => paymentOption.payments === parseInt(months, 10));
            const extraFee = (amount * msiOption.extraFeePercentage);
            const computedAmount = amount + extraFee;
            const msi = computedAmount/months;


            let message = ''
            if (months === '1') {
                message += `$${amount} MXN en Pago de Contado`;
            } else {
                message = `<table style='width: 100%'>`;
                message += `<tr><td colspan='2'>** $${round(msi,2)} MXN a ${months} MSI, total de $${round(computedAmount,2)} MXN </td></tr>`;
                message += `</table>`;
            }

            $('#descMSI').html(message);
            $("#payment-text").html("Pagar $ " + computedAmount + " MXN");
        }

        function updateSubmitText() {
            const total = {!! ($budgetCustomPrice == null) ? $jump->desired_price * $sb['people'] : $budgetCustomPrice * $sb['people'] !!};
            const deposit = {!! $jump->online_deposit * $sb['people'] !!};
            const selection = $('input[type=radio][name=paymentSelection]:checked').val();
            const amount = (selection === 'TOTAL') ? total : deposit;

            $("#payment-text").html(`Pagar $ ${amount} MXN`);
        }

        function round(value, decimals) {
            return Number(Math.round(value+'e'+decimals)+'e-'+decimals);
        }

        function updatePaymentText(selector) {
            const cardNumber = $('#cardNumber').val();
            const msiSelector = $("#msiSelector");
            (cardNumber.length > 0) ? msiSelector.css('display', 'block') : msiSelector.css('display', 'none');
        }

    </script>
@endsection
