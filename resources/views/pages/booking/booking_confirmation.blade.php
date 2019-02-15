<?php use Collective\Html\FormFacade;

    $jump = \App\Jump::find($sb['jump_id']);
?>


@extends('layouts.bookings')

@section('meta-tags')
  <title>Reservas en Línea | Skydive Cuautla</title>
  <meta name="description" content="Reserva con nosotros a través de nuestro Sistema en Línea">
@stop

@section('content')
    <header class="main-header no-margin-bottom">
        <div class="container">
            <h1 class="page-title">Reservando en
                @if(isset($b))
                    {{ $b->dropzone->name }}
                @else
                    {{ \App\Dropzone::find($sb['dropzone'])->name }}
                @endif
            </h1>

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
                <li class="active">Confirmación</li>
                <li>Pago</li>
            </ul>
        </div>
        <div class="progress progress-xs">
            <div class="progress-bar" role="progressbar" aria-valuenow="83.33" aria-valuemin="0" aria-valuemax="100" style="width: 83.33%">
            </div>
        </div>
        <hr class="dotted">
        @include('parts.booking.referidopor')
        <div class="row">
            <div class="col-md-8">
                <form method="post" action="{{ route('paypal.confirm.do.placeholder',[$sb['code']]) }}">
                    <input class="form-control" name="paymentTotal" id="paymentTotal" type="text" value="{{ $sb['total_payment'] }}" style="display: none">
                    {{ csrf_field() }}
                    <div class="panel panel-primary-dark animated fadeInDown">
                        <div class="panel-body">
                            <h3>Datos de Reservacion</h3>
                            <div class="row">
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
                            <h3>Datos del Grupo</h3>
                            <div class="row">
                                <div class="col-lg-6 col-sm-12 text-right"></div>
                                <div class="col-lg-6 col-sm-12">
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
                                <div class="col-lg-6 col-sm-12 text-right">Nombre Completo</div>
                                <div class="col-lg-6 col-sm-12">
                                    @if(isset($b))
                                        {{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name }}
                                    @else
                                        {{ $sb['org_firstname'] }} {{ $sb['org_lastname'] }}
                                    @endif
                                </div>
                                <div class="col-lg-6 col-sm-12 text-right">Email</div>
                                <div class="col-lg-6 col-sm-12">
                                    @if(isset($b))
                                        {{ $b->getLeader()->email }}
                                    @else
                                        {{ $sb['org_email'] }}
                                    @endif
                                </div>
                                <div class="col-lg-6 col-sm-12 text-right">Teléfono</div>
                                <div class="col-lg-6 col-sm-12">
                                    @if(isset($b))
                                        {{ $b->getLeader()->phone }}
                                    @else
                                        {{ $sb['org_phone'] }}
                                    @endif
                                </div>
                            </div>
                            @if($sb['people']>=1)

                            <div class="row">
                                <div class="col-lg-4 text-right">Pasajero # 1</div>
                                <div class="col-lg-8 text-center">{{ $sb['org_firstname']." ".$sb['org_lastname'] }}</div>

                                @for($i=2;$i<=$sb['people'];$i++)
                                <div class="col-lg-4 text-right">Pasajero # {{ $i }}</div>
                                <div class="col-lg-8 text-center">{{ $sb['name_pax'.$i]." ".$sb['last_pax'.$i] }}</div>
                                @endfor
                            </div>
                            @endif
                            <h4>Seleccione Metodo de Pago</h4>
                            <div class="row">
                                <div class="col-xs-12 col-sm-8 col-sm-offset-2 text-justify">
                                    <div class="radio">
                                        <input type="radio" class="form-control" name="paymentType" id="paymentTypeD" value="D" checked="checked" required="required" >
                                        <label for="paymentTypeD">
                                            Pagar solo Depósitos - $ {{ $jump->online_deposit * $sb['people'] }} MXN.
                                            ($ {{ $jump->desired_price }} MXN c/u)
                                        </label>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-8 col-sm-offset-2 text-justify">
                                    <div class="radio">
                                        <input type="radio" class="form-control" name="paymentType" id="paymentTypeD" value="F" checked="checked" required="required" >
                                        <label for="paymentTypeD">
                                            Pagar total de contado - $ {{ $jump->desired_price * $sb['people'] }} MXN.
                                            ($ {{ $jump->desired_price }} MXN c/u)
                                        </label>
                                    </div>
                                </div>
                                @if($jump->msi)
                                    <div class="col-xs-12 col-sm-8 col-sm-offset-2 text-justify">
                                        <div class="radio">
                                            <input type="radio" class="form-control" name="paymentType" id="paymentTypeMSI" value="MSI" required="required">
                                            <label for="paymentTypeF">
                                                Pagar total a MSI - $ {{ $jump->msi_price * $sb['people'] }} MXN
                                                ($ {{ $jump->msi_price }} MXN c/u)
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-xs-12 text-center">
                                    <p class="text-muted" style="color: red">
                                        * Es necesario que se presente el titular de la tarjeta el día del salto con identificación oficial y la tarjeta que se será utilizada para el pago *
                                    </p>
                                </div>
                            </div>
                            <div class="row " style="margin-top: 20px; padding: 10px;">
                                <div class="col-sm-6 col-xs-12 alert alert-success text-center">
                                    Total a Pagar en Línea
                                    <h3 id="total_shown">$ - MXN</h3>
                                </div>
                                <div class="col-sm-6 col-xs-12 alert alert-warning text-center">
                                    Total a Pagar en la Zona de Salto
                                    <h3 id="total_dz">$ - MXN</h3>
                                </div>
                            </div>
                        </div>
                        <div class="panel-footer">
                            <div class="row">
                                <form>
                                    <div class="col-lg-6 pull-left">
                                        <a class="btn btn-block btn-danger" href="{{ URL::previous() }}">Salir</a>
                                    </div>
                                    <div class="col-lg-6 pull-right">
                                        @if(isset($b))
                                            <a class="btn btn-block btn-success" href="{{ route('paypal.confirm.do.placeholder',[$b->code]) }}"> Continuar con el Pago <i class="fa fa-arrow-circle-right"></i></a>
                                        @else
                                            <button type="submit" class="btn btn-block btn-success" > Continuar con el Pago <i class="fa fa-arrow-circle-right"></i></button>
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </form>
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
                                    @if(isset($b))
                                        @if($b->dropzone->id==1)
                                            <strong>Skydive Cuautla</strong><br>
                                            <a href="https://goo.gl/maps/DQfoArdAu9k">Carr. Tlayecac - Huitzililla, Aerodromo de Huitzililla, Huitzililla, 62720 Cuautla, MOR.</a><br>
                                            Mail: <a href="#">info@skydivecuautla.com</a><br>
                                        @elseif($b->dropzone->id==2)
                                            <strong>Skydive Puebla</strong><br>
                                            <a href="https://goo.gl/maps/hCr66pxGkQ62">Av. 6 Sur de Atlixco, Aerodrómo de Atlixco, Atlixco, PUE.</a><br>
                                            Mail: <a href="#">info@skydivepuebla.com</a><br>
                                        @else
                                            <strong>Skydive PuertoEscondido</strong><br>
                                            <a href="https://goo.gl/maps/HKXN1wh3vZs">Las Brisas, Playa Zicatela, 70934 Brisas de Zicatela, OAX.</a><br>
                                            Mail: <a href="#">info@skydivepuertoescondido.com</a><br>
                                        @endif
                                    @else
                                        @if($sb['dropzone']==1)
                                            <strong>Skydive Cuautla</strong><br>
                                            <a href="https://goo.gl/maps/DQfoArdAu9k">Carr. Tlayecac - Huitzililla, Aerodromo de Huitzililla, Huitzililla, 62720 Cuautla, MOR.</a><br>
                                            Mail: <a href="#">info@skydivecuautla.com</a><br>
                                        @elseif($sb['dropzone']==2)
                                            <strong>Skydive Puebla</strong><br>
                                            <a href="https://goo.gl/maps/hCr66pxGkQ62">Av. 6 Sur de Atlixco, Aerodrómo de Atlixco, Atlixco, PUE.</a><br>
                                            Mail: <a href="#">info@skydivepuebla.com</a><br>
                                        @else
                                            <strong>Skydive PuertoEscondido</strong><br>
                                            <a href="https://goo.gl/maps/HKXN1wh3vZs">Las Brisas, Playa Zicatela, 70934 Brisas de Zicatela, OAX.</a><br>
                                            Mail: <a href="#">info@skydivepuertoescondido.com</a><br>
                                        @endif
                                    @endif

                                </address>
                            </address>

                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <div style="min-height: 100px"></div>
@endsection

@section('customscripts')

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
        $(function(){
            $("input:submit").attr("disabled",true);
            updateTotal();
        });


        $('#InputTypeReservation').change(function(){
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
            var jumpid = $('#InputTypeReservation').val();
            var qty = $(this).val();

            $.ajax({url: "http://localhost:8000/admin/api/v1/jumps/"+jumpid,
                success: function(result){


                    if(result!=null){
                        $('#dep-can').html(qty);
                        $('#dep-tot').html(qty*result.desired_deposit);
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

        $("input:radio[name=opt]").click(function(){
            $("#payment-total").html($('input:radio[name=opt]:checked').val())
            $("input:submit").attr("disabled",false);
        });

        $("input:radio[name=opt]").click(function(){
            $radio = $('input[name=opt]:checked');
            switch ($radio.attr("id")){
                case "opt1":
                case "opt2":
                    $("input:submit").val("Procesar con Paypal");
                    $("#payment-total").html($('input:radio[name=opt]:checked').val())
                    $("input:submit").attr("disabled",false);
                    break;
                case "opt3":
                    $("input:submit").val("Continuar");
                default:
            }
        });


        function updateTotal(){
            var paymentType = $('input:radio[name=paymentType]:checked').val();
            var people = {!! $sb['people'] !!};
            var deposit = {!! $jump->online_deposit !!};
            var regPrice = {!! $jump->desired_price !!};
            var msiPrice = {!! ($jump->msi) ? $jump->msi_price : 0 !!};

            var totalshown = $('#total_shown');
            var totaldz = $('#total_dz');
            var paymentTotal = $('#paymentTotal');
            switch (paymentType) {
                case 'D':
                    var online = people*deposit;
                    var dz = (people*regPrice) - online;
                    totalshown.html('$ ' + people*deposit + ' MXN');
                    totaldz.html('$ ' + dz + ' MXN');
                    paymentTotal.val(people*deposit);
                    break;
                case 'F':
                    var online = people*regPrice;
                    totalshown.html('$ ' + online + ' MXN');
                    totaldz.html('$ 0 MXN');
                    paymentTotal.val(online);
                    break;
                case 'MSI':
                    var online = people*msiPrice;
                    totalshown.html('$ ' + online + ' MXN');
                    totaldz.html('$ 0 MXN');
                    paymentTotal.val(online);
                    break;
                default:
                    console.log('Error...');
            }
        }

        $('input:radio[name=paymentType]').on('click', function(){
            updateTotal();
        });
    </script>
@endsection