<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Detach User Roles')

@section('subtitle', 'Roles for User #'.$user->id)

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('users.roleSubDo',$user->id)), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="col-lg-12">
                        <h2>{{ $user->first_name.' '.$user->last_name }}</h2>

                        <h4>Current User Roles:</h4>
                        <ul>
                            @foreach($user->getRoles() as $r)
                                <li>{{ $r->name.' - '.$r->slug }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="form-group">
                        <div class="col-md-6 col-xs-12">
                            <select name="role" class="form-control">
                                @foreach($roles as $r)
                                    <option value="{{ $r->id }}">{{ $r->name.' - '.$r->slug }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 col-xs-12">
                            {{ Form::submit('Detach Role', array('class' => 'btn btn-warning btn-block btn-flat')) }}
                        </div>
                    </div>

                    {!! FormFacade::close() !!}
                </div>
                <div class="box-footer">
                    <div class="col-md-4 pull-left">
                        <a href="{{ route('users.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                    </div>
                </div>
            </div>

        </div>
    </div>


@endsection

@section('page-scripts')

@endsection