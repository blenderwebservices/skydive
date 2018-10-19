<?php use Collective\Html\FormFacade; ?>


@extends('layouts.bookings')

@section('meta-tags')
    <title>Reservas en Línea | Skydive Cuautla</title>
    <meta name="description" content="Reserva con nosotros a través de nuestro Sistema en Línea">
@stop

@section('content')

    <header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">Pagos en Línea</h1>

            <ol class="breadcrumb pull-right">
                <li>
                    <a class="btn btn-warning" href="/mi-reserva/{{$b->code}}">
                        <i class="fa fa-arrow-left"></i>
                        Volver a Panel de Reserva
                    </a>
                </li>
            </ol>
        </div>
    </header>

    <div class="container">

        <div class="row">
            <div class="col-sm-8 col-sm-offset-2 col-xs-12">
                <form method="post" id="pay" class="form-horizontal well" name="pay" role="form" action="{{ route('my.booking.payment.do',[$b->id]) }}">
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-xs-6 set-right">Zona de Salto</div>
                        <div class="col-xs-6 set-left">
                                {{ $b->dropzone->name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-6 set-right">Tipo de Salto</div>
                        <div class="col-xs-6 set-left">
                                {{ $b->getJump()->description }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-6 set-right"></div>
                        <div class="col-xs-6 set-left">
                            {{ $b->customers->count() }}
                            @if($b->customers->count()==1)
                                persona
                            @else
                                personas
                            @endif
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-6 set-right">
                            A Nombre de
                        </div>
                        <div class="col-xs-6 set-left">
                            {{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name }}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 text-center">
                            <h3>Seleccione una opción de pago:</h3>
                            @if($b->getJump()->type == 'T-JUMP')
                                <h6 class="text-muted text-center" style="color: darkred;">
                                    Existe un recargo de 5% para pago en linea de T-JUMP.
                                </h6>
                            @endif
                        </div>
                        <div class="col-xs-12">
                            <div class="row">
                                @if($b->hasDeposit())
                                    <div class="col-xs-12">
                                        <div class="form-check text-center">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="radio" name="paymentSelection" value="TOTAL" checked>
                                                $ {{ $b->getReservationDiffExisting() }}.00 MXN
                                                <br>
                                                <span class="text-muted" style="font-size: 1rem">
                                                    Completar pago total de la reserva
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-xs-4">
                                        <div class="form-check text-center">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="radio" name="paymentSelection" value="DEPOSIT" checked>
                                                $ {{ $b->getDepositTotalExisting() }}.00 MXN
                                                <br />
                                                <span class="text-muted" style="font-size: 1rem">
                                                    Pago de Anticipo
                                                </span>
                                                <br />
                                                <span class="text-muted" style="font-size: 1rem">
                                                    ({{ $b->customers->count() }} x $ {{ $b->getDepositIndividualExisting() }}.00 MXN)
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    @if($b->hasAmountBelowOpenPayLimit())
                                    <div class="col-xs-4">
                                        <div class="form-check text-center">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="radio" name="paymentSelection" value="TOTAL">
                                                $ {{ $b->getReservationTotalExisting() }}.00 MXN
                                                <br />
                                                <span class="text-muted" style="font-size: 1rem">
                                                    Pago total de la Reserva
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                    @if($b->getJump()->msi && $b->hasAmountBelowOpenPayLimit())
                                    <div class="col-xs-4">
                                        <div class="form-check text-center">
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="radio" name="paymentSelection" value="TOTALMSI">
                                                $ {{ $b->getReservationTotalExistingMSI() }}.00 MXN
                                                <br />
                                                <span class="text-muted" style="font-size: 1rem">
                                                    Pago total de la Reserva a MSI
                                                </span>
                                                <br />
                                                <span class="text-muted" style="font-size: 1rem">
                                                    ({{ $b->customers->count() }} x $ {{ $b->getTotalIndividualExistingMSI() }}.00 MXN)
                                                </span>
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 text-center">
                            <h6 class="text-muted text-center" style="color: darkred">
                                Es necesario que se presente el titular de la tarjeta el día del salto con identificación oficial y la tarjeta que se será utilizada para el pago *
                            </h6>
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
                        @if($b->getJump()->msi == true)
                        <div class="form-group" id="msiSelector" style="display:none">
                            <div class="col-sm-8 col-sm-offset-2">
                                <label for="cardNumber">Mensualidades</label>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <select id="paymentPlan" name="paymentPlan" class="form-control">
                                            <option value="3">3 Meses sin intereses</option>
                                            <option value="6">6 Meses sin intereses</option>
                                            <option value="9">9 Meses sin intereses</option>
                                            <option value="12">12 Meses sin intereses</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <p id="descMSI" class="text-muted text-center"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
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
                                            <option value="17">2017</option>
                                            <option value="18">2018</option>
                                            <option value="19">2019</option>
                                            <option value="20">2020</option>
                                            <option value="21">2021</option>
                                            <option value="22">2022</option>
                                            <option value="23">2023</option>
                                            <option value="24">2024</option>
                                            <option value="25">2025</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-8 col-sm-offset-2">
                                <span>Transacciones realizadas vía:</span>
                                <img class="img-responsive" src="{{ asset('img/openpay/openpay.png') }}" alt="openpay logo img">
                            </div>
                            <div class="col-sm-6  col-sm-offset-4">
                                <a id="pay-button" class="btn btn-flat btn-primary btn-block lead">
                                    <i class="fa fa-lock" aria-hidden="true"></i>
                                    <span id="payment-text">Pagar</span>
                                </a>
                            </div>
                        </div>
                    </fieldset>
                    <div class="form-group">
                        <div class="col-sm-8 col-sm-offset-2">
                            <img class="img-responsive" src="{{ asset('img/openpay/security.png') }}" alt="security img">
                            <p>Tus pagos se ejecutan de forma segura con encriptación de 256 bits.</p>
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

        .form-check-label {
            font-size: 2rem;
            text-align: center;
            color: #0099da;
            font-weight: bold;
        }
    </style>

    <script>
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
                    typeCard = OpenPay.card.cardType(cardNumber)
                    var cardClass = typeOfCard(typeCard)
                    addClass(cardNumberInput, cardClass)
                }
            } else {
                setTimeout(function() {
                    if (cardNumber.length >=6) {
                        typeCard = OpenPay.card.cardType(cardNumber)
                        var cardClass = typeOfCard(typeCard)
                        addClass(cardNumberInput,cardClass)
                    }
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

            var cardField = document.querySelector("#cardNumber");
            addEvent( cardField, 'change', guessingPaymentMethod);
            addEvent( cardField, 'keyup', guessingPaymentMethod);

            doSubmit = false;

            var payButton = document.querySelector("#pay-button")
            addEvent(payButton, 'click', openpayDoPay)

            updatePaymentOptions();

        });


        $('#paymentPlan').on('change', updatePaymentOptions);

        function updatePaymentOptions () {
            updatePaymentText();
            updateMSI();
        }

        function updateMSI (){
            total = {!! $b->getReservationTotalExistingMSI() !!};
            months = $('#paymentPlan').val();
            msi = total/months;

            $('#descMSI').html("a " + months + " meses sin intereses de $ " + round(msi,2) + " MXN");
        }

        function round(value, decimals) {
            return Number(Math.round(value+'e'+decimals)+'e-'+decimals);
        }

        $( "input[type=radio][name=paymentSelection]" ).change(updatePaymentOptions);

        function updatePaymentText() {
            var deposit = {!! $b->getDepositTotalExisting() !!};
            var total = {!! $b->getReservationTotalExisting() !!};
            var paymentPlan = $('#paymentPlan').val();
            var totalMSI = {!! $b->getReservationTotalExistingMSI() !!};

            var selected = $("input[type=radio]:checked").val();
            var paymentTextElem = $("#payment-text");
            if ( selected == "TOTAL") {
                paymentTextElem.html("Pagar $ " + total + " MXN");
            } else if ( selected == "TOTALMSI") {
                paymentTextElem.html("Pagar $ " + totalMSI + " MXN a  " + paymentPlan + " MSI");
            } else if ( selected == "DEPOSIT") {
                paymentTextElem.html("Pagar $ " + deposit + " MXN");
            }

            if (selected=="TOTALMSI") {
                $("#msiSelector").css('display', 'block');
            } else {
                $("#msiSelector").css('display', 'none');
            }
        }
    </script>
@endsection
