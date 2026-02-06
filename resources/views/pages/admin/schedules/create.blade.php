<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Edit Schedule')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'schedules.store'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="description" class="control-label">Description</label>
                        {{ FormFacade::text('description',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="day_week" class="control-label">Day of the  Week</label>
                        <select class="form-control" name="day_week">
                            <option value="MONDAY">Monday</option>
                            <option value="TUESDAY">Tuesday</option>
                            <option value="WEDNESDAY">Wednesday</option>
                            <option value="THURSDAY">Thursday</option>
                            <option value="FRIDAY">Friday</option>
                            <option value="SATURDAY">Saturday</option>
                            <option value="SUNDAY">Sunday</option>
                        </select>
                    </div>

                    <div class="row">

                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="hour" class="control-label" >Hour</label>
                                <div id='datetimepicker3' class="input-group date">
                                    {{ FormFacade::text('hour',null, array('class'=>'form-control', 'id' => 'hour') ) }}
                                    <span class="input-group-addon">
                              <span class="fa fa-clock-o"></span>
                            </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="capacity" class="control-label" >Capacity</label>
                                <div class="input-group date">
                                    {{ FormFacade::number('capacity',null, array('class'=>'form-control') ) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('schedules.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                        </div>
                        <div class="col-xs-4 pull-right">
                            {{ Form::submit('Register', array('class' => 'btn btn-primary btn-block btn-flat','id'=>'submit-btn')) }}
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
            $('#hour').datetimepicker({
                format: 'HH:mm',
                stepping: 15
            });

        });
    </script>
@endsection