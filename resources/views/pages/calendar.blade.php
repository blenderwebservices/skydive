@extends('layouts.main')

@section('title', 'Principal')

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
                    <form action="{{ route('reservas.mail') }}" method="post">
                        <div class="panel-heading">Calendario de Reservacion</div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div id="calendar">

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div id="div1">
                                        <h3>Disponibilidad <small>(Seleccione una Fecha)</small></h3>
                                        <p>No Hay Disponibilidad</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
            <div class="col-md-4">
                <section>
                    <div class="panel panel-primary">
                        <div class="panel-heading"><i class="fa fa-envelope-o"></i> {{ trans('bookings.extra_info') }}</div>
                        <div class="panel-body">
                            <h4 class="section-title no-margin-top">{{ trans('bookings.contact') }}</h4>
                            <address>
                                <strong>Skydive Puebla</strong><br>
                                Av. Euskaro # 86,<br>
                                Colonia Industrial,<br>
                                Delegacion Gustavo A. Madero, CP. 07800 <br>
                                <abbr title="Phone">P:</abbr><phone>+52(55)55178529</phone><br>
                                Mail: <a href="#">info@skydivepuebla.com</a>
                            </address>
                            <address>
                                <strong>Skydive Cuautla</strong><br>
                                Av. Euskaro # 86,<br>
                                Colonia Industrial,<br>
                                Delegacion Gustavo A. Madero, CP. 07800 <br>
                                <abbr title="Phone">P:</abbr><phone>+52(55)55178529</phone><br>
                                Mail: <a href="#">info@skydivecuautla.com</a>
                            </address>

                            <!-- Business Hours -->
                            <h4 class="section-title no-margin-top">{{ trans('bookings.hours') }}</h4>
                            <ul class="list-unstyled">
                                <li><strong>{{ trans('bookings.schedule') }}</strong> 9am - 6pm</li>
                            </ul>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>


@endsection

@section('customscripts')
    <!-- CUSTOM SCRIPTS -->
    <link rel="stylesheet" href="{{ asset('css/calendar/custom.css') }}" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
    <script src="{{asset('js/jquery-ui/jquery-ui.js')}}"></script>

    <script>
        $.datepicker.setDefaults( $.datepicker.regional[ "es" ] );

        $('#calendar').datepicker({
            onSelect: function(date){
                $.ajax({url: "admin/api/v1/bookings/availability/1/"+date ,
                    success: function(result){

                        if(result.length>0){

                            var counter=0;
                            $("#div1").html("<h3>Disponibilidad <small>"+date+"</small></h3>");
                            for(i=0;i<result.length;i++){

                                $("#div1").append("<a href='/templates/1/"+date+"' class='btn btn-primary btn-flat btn-block'>"+String(result[i].hour+"<a>"));

                            }
                            //$("#div1").html(JSON.stringify(result));
                        } else {
                            $("#div1").html("<h3>Disponibilidad <small>"+date+"</small></h3>");
                            $("#div1").append("<p>No Hay Disponibilidad</p>");
                        }
                    },
                   error: function(result){
                       $("#div1").html("<h3>Disponibilidad <small>"+date+"</small></h3>");
                       $("#div1").append("<p>N/A</p>");
                   }
                });
            },
            inline: true,
            firstDay: 1,
            dateFormat: 'dd-mm-yy',
            showOtherMonths: true,
            dayNamesMin: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
            format: 'YYYY-mm-dd',
        });


    </script>
@endsection