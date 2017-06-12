<?php use Carbon\Carbon; ?>
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('header-scripts')

@endsection

@section('content')

        <div class="row">
            <div class="col-md-8 col-xs-12">
            @if($dz->id==2)
                <div class="box box-danger animated fadeInDown">
            @elseif($dz->id==3)
                <div class="box box-warning animated fadeInDown">
            @elseif($dz->id==1)
                <div class="box box-primary animated fadeInDown">
            @endif
                    <form action="{{ route('reservas.mail') }}" method="post">
                        <div class="box-header with-border">
                            <h3 class="box-title">{{ $dz->name }}</h3>
                            <div class="form-group">
                                <label class="col-sm-2 control-label" for="dz">Change Dropzone</label>
                                <select class="col-sm-10" name="dz" onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                                    @foreach($dzs as $d)
                                        @if($d->id == $dz->id)
                                            <option selected value="{{ route('agency.month',['dropzone'=>$d->id]) }}">{{ $d->name }}</option>
                                        @else
                                            <option value="{{ route('agency.month',['dropzone'=>$d->id]) }}">{{ $d->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="box-body">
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
            <div class="col-md-4 col-xs-12">
                @if($dz->id==2)
                    <div class="box box-danger animated fadeInDown">
                @elseif($dz->id==3)
                    <div class="box box-warning animated fadeInDown">
                @elseif($dz->id==1)
                    <div class="box box-primary animated fadeInDown">
                @endif
                    <div class="box-header with-border">
                        <div id="div1-title">
                            <h4 class="box-title" id="title">Availability in {{ $dz->name }}</h4>
                        </div>
                    </div>
                    <div class="box-footer">
                        <h3>Agency Commission</h3>
                        <h4>
                            @if(\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->is_partner_commission!=0)
                                $ {{ \Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->is_partner_commission }} MXN
                            @else
                                N/A ($ 0.00 MXN)
                            @endif
                        </h4>
                    </div>
                    <div class="box-body" id="div1">
                            <p>Select a Date</p>
                    </div>

                </div>
            </div>


@endsection

@section('page-scripts')
    <!-- CUSTOM SCRIPTS -->
    <link rel="stylesheet" href="{{ asset('css/calendar/custom.css') }}" />
    <script src="{{asset('js/jquery-ui/jquery-ui.js')}}"></script>

    <style>

        td.ui-datepicker-unselectable span.ui-state-default {
            color: rgba(139, 0, 0, 0.54);!important;
        }

        .btn {
            border-radius: 0;
        }

    </style>
    <?php
        if($dz->id==1){
            $minDate = 3;
        } else if($dz->id==2) {
            $minDate = 3;
        } else {
            $minDate = 0;
        }
    ?>
    <script>
        $.datepicker.setDefaults( $.datepicker.regional[ "es" ] );

        $('#calendar').datepicker({
            inline: true,
            firstDay: 1,
            dateFormat: 'dd-mm-yy',
            showOtherMonths: false,
            format: 'YYYY-mm-dd',
            maxDate: "+3m",
            minDate: {{ $minDate }},
            onSelect: function(date){
                $.ajax({url: "/api/v1/bookings/availability/{{ $dz->id }}/"+date,
                    success: function(result){

                        if(result.length>0){

                            var counter=0;
                            $("#title").html("<h3 class=\"box-title\">Availability in {{ $dz->name }} </h3>");
                            $("#div1").html("<h4>"+date+"</h4>");
                            for(i=0;i<result.length;i++){

                                $("#div1").append("<a style='width: 40%' href='/admin/agency/new/"+{{ $dz->id }}+"/"+String(result[i].hour)+"/"+date
                                        +"' class='btn btn-primary btn-flat'>"+String(result[i].hour)+" | Available <a><br>");

                            }
                            //$("#div1").html(JSON.stringify(result));
                        } else {

                            $("#div1").html("<h4>"+date+"</h4>");
                            $("#div1").append("<p>No Availability</p>");
                        }
                    },
                    error: function(result){
                        $("#div1").html("<h4>"+date+"</h4>");
                        $("#div1").append("<p>N/A</p>");
                    }
                });
            }
        });

    </script>

@endsection