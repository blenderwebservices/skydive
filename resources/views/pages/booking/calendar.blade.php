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
            <li class="active">Fecha & Hora</li>
            <li>Datos de Reserva</li>
            <li>Confirmación</li>
            <li>Pago</li>
        </ul>
    </div>
    <div class="progress progress-xs">
        <div class="progress-bar" role="progressbar" aria-valuenow="49.98" aria-valuemin="0" aria-valuemax="100" style="width: 49.98%">
        </div>
    </div>
    <hr class="dotted">
    @include('parts.booking.referidopor')
    <div class="row">

        <div class="col-md-8">
            <div class="panel panel-primary-dark animated fadeInDown">
                <form action="" method="post">
                    <div class="panel-heading">Calendario de Reservacion</div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div id="calendar">

                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
        </div>
        <div class="col-md-4">
            <section>
                <div id="date-select" class="panel panel-primary">
                    <div class="panel-heading"><i class="fa fa-calendar-check-o"></i>Disponibilidad</div>
                    <div class="panel-body">
                        <div id="div1" class="text-center">
                            <h3><small>(Seleccione una Fecha)</small></h3>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="alert alert-info">
                <ul>
                    <li>
                        Si no encuentras el horario de tu preferencia, intenta llamarnos al +52 (55) 5517.8529
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div style="min-height: 200px"></div>
</div>


@endsection

@section('customscripts')
    <!-- CUSTOM SCRIPTS -->
    <link rel="stylesheet" href="{{ asset('css/calendar/custom.css') }}" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
    <script src="{{asset('js/jquery-ui/jquery-ui.js')}}"></script>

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

    <style>

        td.ui-datepicker-unselectable span.ui-state-default {
            color: rgba(139, 0, 0, 0.54);!important;
        }

        .btn {
            border-radius: 0;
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
    </style>
    <script>
        $.datepicker.setDefaults( $.datepicker.regional[ "es" ] );

        $('#calendar').datepicker({
            inline: true,
            firstDay: 1,
            dateFormat: 'dd-mm-yy',
            showOtherMonths: false,
            dayNamesMin: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
            format: 'YYYY-mm-dd',
            maxDate: "+6m",
            minDate: 1,
            onSelect: function(date){
                $('#date-select').goTo();
                $.ajax({url: "/api/v1/bookings/availability/{{{ $dz->id }}}/"+date+"/{{{ Session::get('people') }}}",
                    success: function(result){

                        if(result.length>0){

                            var counter=0;
                            $("#div1").html("<h3> <small>"+date+"</small></h3>");
                            for(i=0;i<result.length;i++){

                                $("#div1").append("<a style='width: 100%' href='/reservacion/nueva/{{{ $dz->id }}}/"+date+"/"+String(result[i].hour)
                                        +"' class='btn btn-primary btn-flat'>"+String(result[i].hour)+"<a><br>");

                            }
                            //$("#div1").html(JSON.stringify(result));
                        } else {
                            $("#div1").html("<h3> <small>"+date+"</small></h3>");
                            $("#div1").append("<p>No existe disponiblidad para esta fecha.</p>");
                        }
                    },
                   error: function(result){
                       $("#div1").html("<h3> <small>"+date+"</small></h3>");
                       $("#div1").append("<p>N/A</p>");
                   }
                });
            }
        });

        (function($) {
            $.fn.goTo = function() {
                $('html, body').animate({
                    scrollTop: $(this).offset().top + 'px'
                }, 'fast');
                return this; // for chaining...
            }
        })(jQuery);


    </script>
@endsection
