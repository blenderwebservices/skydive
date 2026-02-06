<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Edit Schedule #'.$s->id)

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('schedules.update',$s->id)), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <div class="form-group">
                        <label for="description" class="control-label">Description</label>
                        {{ FormFacade::text('description',$s->description, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="day_week" class="control-label">Day of the  Week</label>
                        {{ FormFacade::text('description',$s->day_week, array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                        <div id='datetimepicker3' class="input-group date">
                            {{ FormFacade::text('date',null, array('class'=>'form-control', 'id' => 'date') ) }}
                            <span class="input-group-addon">
                                      <span class="fa fa-clock-o"></span>
                                    </span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="hour" class="control-label">Hour</label>
                        {{ FormFacade::text('hour',$s->hour, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="capacity" class="control-label">Capacity</label>
                        {{ FormFacade::text('capacity',$s->capacity, array('class'=>'form-control') ) }}
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('exceptions.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                        </div>
                        <div class="col-xs-4 pull-right">
                            {{ Form::submit('Edit', array('class' => 'btn btn-primary btn-block btn-flat','id'=>'submit-btn')) }}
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

    <script>

    </script>
@endsection