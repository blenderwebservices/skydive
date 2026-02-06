<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'New Booking')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <div class="progress-group">
                        <span class="progress-text">Booking Progress</span>
                        <span class="progress-number"><b>3</b>/3</span>
                        <div class="progress sm">
                            <div class="progress-bar progress-bar-info" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'bookings.store'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="dropzone" class="control-label">Dropzone</label>
                                {{ FormFacade::select('dropzone', array('dz1'=>'Cuautla', 'dz2'=>'Puebla'),null , array('class'=>'form-control') ) }}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="budget" class="control-label">Budget</label>
                                {{ FormFacade::text('budget', null, array('class'=>'form-control')) }}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="description" class="control-label" data-provide="datepicker">Jump Date</label>
                                <div id='datetimepicker3' class="input-group date">
                                    {{ FormFacade::text('jump_date',null, array('class'=>'form-control', 'id' => 'jump_date') ) }}
                                    <span class="input-group-addon">
                              <span class="fa fa-calendar"></span>
                            </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="description" class="control-label" >Jump Hour</label>
                                <div id='datetimepicker3' class="input-group date">
                                    {{ FormFacade::text('jump_time',null, array('class'=>'form-control', 'id' => 'jump_time') ) }}
                                    <span class="input-group-addon">
                              <span class="fa fa-clock-o"></span>
                            </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="description" class="control-label" >People Quantity</label>
                                <div class="input-group date">
                                    {{ FormFacade::number('people',null, array('class'=>'form-control') ) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="comments" class="control-label">Comments</label>
                        {{ FormFacade::textarea('comments',null, array('class'=>'form-control') ) }}
                    </div>




                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('bookings.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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
            $('#jump_date').datetimepicker({
                format: 'DD-MM-YYYY'
            });

            $('#jump_time').datetimepicker({
                format: 'HH:mm'
            });

        });
    </script>
@endsection