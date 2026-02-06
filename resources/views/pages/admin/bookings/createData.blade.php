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
                        <span class="progress-number"><b>2</b>/3</span>
                        <div class="progress sm">
                            <div class="progress-bar progress-bar-info" style="width: 66.66%"></div>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'bookings.createData2'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="dropzone" class="control-label">Dropzone</label>
                                {{ FormFacade::text('dropzone',$dz->name, array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                                {{ FormFacade::text('dropzone',$dz->id , array('class'=>'form-control','style'=>'display:none') ) }}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="description" class="control-label" >People Quantity</label>
                                <div class="input-group date">
                                    {{ FormFacade::number('people',$qty, array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                                    {{ FormFacade::text('people',$qty, array('class'=>'form-control','style'=>'display:none') ) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="jump_date" class="control-label" data-provide="datepicker">Jump Date</label>
                                <div id='datetimepicker3' class="input-group date">
                                    {{ FormFacade::text('jump_date',$jd->format('l d \o\f M Y'), array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                                    {{ FormFacade::text('jump_date',$jd->format('d-m-Y'), array('class'=>'form-control','style'=>'display:none') ) }}
                                    <span class="input-group-addon">
                              <span class="fa fa-calendar"></span>
                            </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="jump_time" class="control-label" >Jump Hour</label>
                                <div id='datetimepicker3' class="input-group date">
                                    <select name="jump_time" class="form-control">
                                        @foreach($ss as $s)
                                            <option value="{{ $s->hour }}"> {{ $s->hour }} ({{$s->actualCapacity($jd)}} Slots)</option>
                                        @endforeach
                                    </select>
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
                                <label for="budget" class="control-label">Budget</label>
                                {{ FormFacade::text('budget', null, array('class'=>'form-control')) }}
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="jump_type" class="control-label" >Jump Type</label>
                                <select name="jump_type" class="form-control">
                                    @foreach($js as $j)
                                        <option value="{{ $j->id }}">{{ $j->description.' '.$j->desired_price }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr class="dotted">
                    <h3 class="">Jumpers</h3>
                    @for($i=1; $i<=$qty; $i++)
                        <div class="row">
                            <div class="col-xs-6 col-sm-1">
                                <p class="text-center">#{{ $i }}</p>
                            </div>
                            <div class="col-xs-6 col-sm-2">
                                    {{ FormFacade::text('first_name'.$i, null, array('class'=>'form-control', 'placeholder'=>'First Name')) }}
                            </div>
                            <div class="col-xs-6 col-sm-2">
                                    {{ FormFacade::text('last_name'.$i, null, array('class'=>'form-control', 'placeholder'=>'Last Name')) }}
                            </div>
                            <div class="col-xs-6 col-sm-3">
                                    {{ FormFacade::text('email'.$i, null, array('class'=>'form-control', 'placeholder'=>'Email')) }}
                            </div>
                            <div class="col-xs-6 col-sm-2">
                                    {{ FormFacade::text('phone'.$i, null, array('class'=>'form-control', 'placeholder'=>'Phone')) }}
                            </div>
                            <div class="col-xs-6 col-sm-2">
                                <select class="form-control" name="offer">
                                    @foreach($dz->offers as $o)
                                        <option value="{{ $o->id }}"> {{ '('.$o->code.') '.$o->description }} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xs-6 col-sm-1">
                                <div class="form-group">
                                    @if($i==1)
                                        {{ FormFacade::radio('is_leader', $i, true) }}
                                    @else
                                        {{ FormFacade::radio('is_leader', $i) }}
                                    @endif
                                    <label for="leader" class="control-label">Leader</label>
                                </div>
                            </div>
                        </div>
                    @endfor

                    <hr class="dotted">
                    <div class="form-group">
                        <label for="comments" class="control-label">Comments</label>
                        {{ FormFacade::textarea('comments',null, array('class'=>'form-control') ) }}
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
            $('#jump_date').datetimepicker({
                format: 'DD-MM-YYYY'
            });

            $('#jump_time').datetimepicker({
                format: 'HH:mm',
                stepping: 15
            });

        });
    </script>
@endsection