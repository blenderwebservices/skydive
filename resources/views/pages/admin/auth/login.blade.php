<?php use Collective\Html\FormFacade as Form; ?>
@extends('layouts.login')

@section('page-title','Log In')

@section('content')

    <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>

        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {!! Form::open(array('route' => 'login.do')) !!}
             {{ csrf_field() }}
            <div class="form-group has-feedback">
                {{ Form::email('email',null, array('class' => 'form-control', 'placeholder' => 'Email')) }}
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>

            <div class="form-group has-feedback">
                {{ Form::password('password',array('class' => 'form-control', 'placeholder' => 'Password')) }}
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>

            <div class="row">
                <div class="col-xs-8">
                    <div class="checkbox icheck">
                        <label>
                            {{ Form::checkbox('remember', 'true',array('id'=>'remember-cb')) }} Remember Me
                        </label>
                    </div>
                </div>
                <!-- /.col -->
                <div class="col-xs-4">
                    {{ Form::submit('Log In', array('class' => 'btn btn-primary btn-block btn-flat')) }}
                </div>
                <!-- /.col -->
            </div>

        {!! Form::close() !!}
    </div>

@endsection

@section('page-scripts')
    <script>
        $(function () {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' // optional
            });
        });
    </script>
@endsection