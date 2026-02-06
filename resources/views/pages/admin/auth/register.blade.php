<?php use Collective\Html\FormFacade; ?>
@extends('layouts.login')

@section('page-title', 'Registration')

@section('content')
    <div class="register-box-body">

        <p class="login-box-msg">Register as a New User</p>
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {!! FormFacade::open(array('route' => 'register.do')) !!}
        {{ csrf_field() }}

        <div class="form-group has-feedback">
            {{ FormFacade::text('first_name',null, array('class'=>'form-control', 'placeholder'=>'First Name') ) }}
            <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
            {{ FormFacade::text('last_name',null, array('class'=>'form-control', 'placeholder'=>'Last Name') ) }}
            <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
            {{ FormFacade::email('email',null, array('class'=>'form-control', 'placeholder'=>'Email') ) }}
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>

        <div class="form-group has-feedback">
            {{ FormFacade::password('password',array('class'=>'form-control', 'placeholder'=>'Password') ) }}
            <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
        </div>

        <div class="row">
            <div class="col-xs-8">
                <div class="checkbox">
                    <label>
                        <input type="checkbox" id="accept-terms" onchange="if($('#accept-terms').is(':checked')){$('#submit-btn').removeAttr('disabled');}else{$('input[type=submit]').attr('disabled', 'disabled');}">
                        Accept Terms & Conditions

                    </label>
                </div>
            </div>
            <!-- /.col -->
            <div class="col-xs-4">
                {{ Form::submit('Register', array('class' => 'btn btn-primary btn-block btn-flat','id'=>'submit-btn')) }}
            </div>
            <!-- /.col -->
        </div>
        <div class="row">
            <div class="col-lg-12">
                <a href="{{ route('home') }}">Go Back</a>
            </div>
        </div>
        {!! FormFacade::close() !!}

    </div>
@endsection

@section('page-scripts')
    <script>
        $(function(){
            //Set button disabled
            $("input[type=submit]").attr("disabled", "disabled");
        });
    </script>
@endsection