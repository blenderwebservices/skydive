<?php use Carbon\Carbon; ?>
@extends('layouts.admin')

@section('title', 'Reset Password')

@section('header-scripts')

@endsection

@section('content')
    @if (Session::get('error'))
        <div class="alert alert-error">
            {{ Session::get('error') }}
        </div>
    @endif
    <div class="row">
        <div class="col-lg-12">
            <div class="box box-primary">

                <div class="box-body">
                    {{ Form::open(array('route' => array('reset.do'),'role'=>'form')) }}
                    <div class="form-group">
                        {{ Form::password('old_password', array('placeholder'=>'Current Password','class'=>'form-control', 'required'=>'required')) }}
                    </div>
                    <div class="form-group">
                        {{ Form::password('password', array('placeholder'=>'New Password','class'=>'form-control', 'required'=>'required')) }}
                        {{ Form::password('password_confirmation', array('placeholder'=>'Confirm New Password','class'=>'form-control', 'required'=>'required')) }}
                    </div>
                    {{ Form::submit('Reset Password', array('class' => 'btn btn-flat btn-block btn-success')) }}
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>


@endsection

@section('page-scripts')

@endsection