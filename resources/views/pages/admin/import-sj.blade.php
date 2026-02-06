<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Upload Second Jump Reservations')

@section('header-scripts')

@endsection

@section('content')
    <div class="row">
        <div class="col-lg-6 col-lg-offset-3 col-xs-12">
            <div class="box">
                <div class="box-header text-center text-bold">
                </div>
                <div class="box-body text-center">
                    {!! Form::open(array('route'=>'import.sj.post','method'=>'post','role'=>'form','files'=>true)) !!}
                        {{ csrf_field() }}
                        <div class="form-control margin-bottom">
                            {{ FormFacade::file('database',null , array('id'=>'database') ) }}
                        </div>
                        {!! Form::submit('Submit', array('class'=>'btn btn-primary')) !!}
                    {!! FormFacade::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection

@section('page-scripts')
@endsection