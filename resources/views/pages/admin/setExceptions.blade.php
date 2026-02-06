<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Set Date Calendar')

@section('header-scripts')

@endsection

@section('content')
    <div class="row">
        <div class="col-lg-6 col-lg-offset-3 col-xs-12">
            <div class="box">
                <div class="box-header text-center text-bold">
                </div>
                <div class="box-body text-center">
                    {!! Form::open(array('route'=>'setException.post','method'=>'post','role'=>'form','files'=>true)) !!}
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="inputDz">Drop Zone:</label>
                                    {{ Form::select('inputDz', array(
                                                                      '1' => 'Cuautla',
                                                                      '2' => 'Puebla',
                                                                      '3' => 'Pto. Escondido'
                                                                       ) ,null, array('class' => 'form-control', 'required' => 'required') )  }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="inputDay">Date Start:</label>
                                    <div id='datetimepicker3' class="input-group date">
                                        {{ FormFacade::text('inputDateStarts',null, array('class'=>'form-control', 'id' => 'dateStarts') ) }}
                                        <span class="input-group-addon">
                                      <span class="fa fa-clock-o"></span>
                                    </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="inputDay">Date Finish:</label>
                                    <div id='datetimepicker3' class="input-group date">
                                        {{ FormFacade::text('inputDateEnds',null, array('class'=>'form-control', 'id' => 'dateEnds') ) }}
                                        <span class="input-group-addon">
                                      <span class="fa fa-clock-o"></span>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="inputHourStarts"> Hour: </label>
                                    {{ Form::select('inputHour',
                                                        array(
                                                        '06:00' => '06:00',
                                                        '07:00' => '07:00',
                                                        '08:00' => '08:00',
                                                        '09:00' => '09:00',
                                                        '10:00' => '10:00',
                                                        '11:00' => '11:00',
                                                        '12:00' => '12:00',
                                                        '13:00' => '13:00',
                                                        '14:00' => '14:00',
                                                        '15:00' => '15:00',
                                                        '16:00' => '16:00',
                                                        '17:00' => '17:00',
                                                        '18:00' => '18:00'
                                                                )
                                                        ,null,array('class' => 'form-control', 'required' => 'required') )  }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-lg-offset-3">
                                <div class="form-group">
                                    <label for="inputPlaces"> Capacity: </label>
                                    {{ FormFacade::number('inputPlaces', null, array('class' => 'form-control', 'required' => 'required') ) }}
                                </div>
                            </div>
                        </div>
                    {!! Form::submit('Submit', array('class'=>'btn btn-primary')) !!}
                    {!! FormFacade::close() !!}
                </div>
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
            $('#inputDateStarts').datetimepicker({
                format: 'DD-MM-YYYY'
            });
            $('#inputDateEnds').datetimepicker({
                format: 'DD-MM-YYYY'
            });

        });
    </script>
@endsection