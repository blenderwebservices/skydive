<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Rescheduling Booking #'.$b->code)

@section('subtitle', 'Please select the new date.')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Rescheduling Booking <b>#{{ $b->id }}</b> | Code #<b>{{ $b->code }}</b></h3>
                </div>
                <div class="box-body">
                    <h4 class="text-blue text-bold">Old Schedule</h4>
                    <div class="row">
                        <div class="col-xs-6 col-sm-2">
                            <div class="form-group">
                                <label for="dropzone" class="control-label">Date</label>
                                <input type="text" class="form-control" disabled value="{{ $b->jump_date->format('l d \o\f M, Y') }}">
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-2">
                            <div class="form-group">
                                <label for="description" class="control-label" >Schedule</label>
                                <input type="text" class="form-control" disabled value="{{ $b->jump_time }}">
                            </div>
                        </div>
                    </div>

                    <h4 class="text-blue text-bold">Select new Schedule</h4>
                    <form role="form" action="{{ route('bookings.changes.schedule.do',[$b->id]) }}" method="POST">
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-xs-6 col-sm-2">
                                <div class="form-group">
                                    <label for="dropzone" class="control-label">Date</label>
                                    <input type="text" class="form-control" onchange="getDates()" name="date" id="date" value="{{ $b->jump_date->format('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-2">
                                <div class="form-group">
                                    <label for="description" class="control-label" >Schedule</label>
                                    <select name="schedule" id="schedule" class="form-control">
                                    </select>
                                    <input type="checkbox" name="exception" id="exception" style="display: none;" value="exception">
                                </div>
                            </div>
                        </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('bookings.info',[$b->id]) }}" class="btn btn-danger btn-block btn-flat">Go Back to Info</a>
                        </div>
                        <div class="col-xs-4 pull-right">
                            <button type="submit" class="btn btn-warning btn-block btn-flat">Update</button>
                        </div>
                        <!-- /.col -->
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('page-scripts')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
    <script>
        $("#date").datepicker({
            dateFormat: 'yy-mm-dd',
            format: 'YYYY-mm-dd',
            onSelect: function()
            {
                var date = new Date($(this).datepicker('getDate'));
                $.ajax({url: "/admin/api/v1/get/bookings/"+{{ $b->dropzone->id }}+"/"+date.toISOString().slice(0, 10),
                    success: function(result){
                        $("#schedule").html();
                        if(result.length>0){
                            var counter=0;
                            for(i=0;i<result.length;i++){
                                hour = new Date(result[i].hour);
                                if(result[i].pivot.schedule_id==null){
                                    $('#exception').attr('checked', true);
                                    var id = result[i].pivot.exception_id;
                                }else{
                                    var id = result[i].pivot.schedule_id;
                                }
                                $("#schedule").append("<option value=\""+String(id)+"\"> "
                                        + String(result[i].hour) + " </option>");
                            }
                        } else {
                            alert("No Availability!");
                        }
                    },
                    error: function(result){
                        alert("Error! "+result);
                    }
                });
            }
        });

        function getDates() {
            date = $("#date").datepicker('getDate');

        }
    </script>
@endsection
