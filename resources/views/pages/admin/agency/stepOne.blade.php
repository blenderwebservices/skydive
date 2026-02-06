<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'New Booking for '.$dz->name)

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <div class="progress-group">
                        <span class="progress-text">Booking Progress</span>
                        <span class="progress-number"><b>1</b>/3</span>
                        <div class="progress sm">
                            <div class="progress-bar progress-bar-info" style="width: 33.33%"></div>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('agency.bookings.new.two',$dz->id,$sc->hour,$date)), ['role'=> 'form', "id"=>"myForm"]) !!}
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-xs-12 col-sm-3">
                            <div class="form-group">
                                <label for="dropzone" class="control-label">Dropzone</label>
                                <input type="text" disabled class="form-control" value="{{ $dz->name }}">
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-3">
                            <div class="form-group">
                                <label for="description" class="control-label" data-provide="datepicker">Jump Date</label>
                                <div id='datetimepicker3' class="input-group date">
                                    <input class="form-control" type="text" disabled value="{{ $date }}">
                                    <span class="input-group-addon">
                              <span class="fa fa-calendar"></span>
                            </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-3">
                            <div class="form-group">
                                <label for="description" class="control-label" data-provide="datepicker">Jump Hour</label>
                                <div id='datetimepicker3' class="input-group date">
                                    <input class="form-control" type="text" disabled value="{{ $sc->hour }}">
                                    <span class="input-group-addon">
                              <span class="fa fa-calendar"></span>
                            </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-3">
                            <div class="form-group">
                                <label for="people" class="control-label" >People Quantity
                                    <br>
                                    <span style="color: red;">( Max. {{ $sc->capacity-$dz->getBookingsPaxHours($date,$sc->hour) }} )</span></label>
                                    <select name="people" class="form-control" required="required">
                                        <?php
                                        $max = $sc->capacity-$dz->getBookingsPaxHours($date, $sc->hour);
                                        $limit = ($max >= 4) ? 4 : $max;
                                        ?>
                                        @for($i = 1; $i <= $limit ; $i++ )
                                        <option value="{{$i}}">
                                            {{$i}} pax
                                        </option>
                                        @endfor
                                    </select>
                                    <!--
                                    {{ FormFacade::number('people',null, array('class'=>'form-control', 'required'=>'required', 'placeholder'=>'1','min'=>'1' , 'id'=>'people', 'title'=>'Max '.($sc->capacity-$dz->getBookingsPaxHours($date,$sc->hour)) ) ) }}
                                    -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ URL::previous() }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                        </div>
                        <div class="col-xs-4 pull-right">
                                {{ Form::submit('Continue', array('class' => 'btn btn-primary btn-block btn-flat','id'=>'submit-btn')) }}
                        </div>
                        <!-- /.col -->
                    </div>
                    {!! FormFacade::close() !!}
                </div>
                <!-- /.box-body -->
            </div>
        </div>
    </div>

@endsection

@section('page-scripts')

    <script src="{{ asset('bower_components/moment/moment.js') }}"></script>
    <script src="{{ asset('bower_components/datetimepicker/build/js/bootstrap-datetimepicker.min.js') }}"></script>
    <link href="{{ asset('bower_components/datetimepicker/build/css/bootstrap-datetimepicker.min.css') }}"/>


    <script>
        $(function () {
            $("#jump_date").datetimepicker({
                format: 'DD-MM-YYYY'
            });

        });
        $( "form" ).submit(function( e ) {
            if($("#people").val()>{!! $sc->capacity-$dz->getBookingsPaxHours($date,$sc->hour) !!}){
                if(confirm("Capacity exceeded, continue?")){

                } else {
                    e = e || window.event; // support  for IE8 and lower
                    e.preventDefault(); // stop browser from doing native logic

                    document.location.replace(document.referrer);
                    window.history.back();
                }
            }

        });
    </script>
@endsection