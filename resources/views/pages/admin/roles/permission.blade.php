<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Roles')

@section('subtitle', 'Role #'.$role->id.' Permissions')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h2>{{ $role->name.' - '.$role->slug }}</h2>
                    <h4>Current Permissions</h4>
                    <ul>
                        @foreach(array_keys($role->permissions) as $p)
                            <li>{{ $p }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('roles.addPermissionDo',$role->id)), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="form-group-sm">
                        <div class="col-md-6 col-xs-12">
                            {{ FormFacade::text('name',null, array('class'=>'form-control', 'autofocus'=>'autofocus') ) }}
                        </div>
                        <div class="col-md-6 col-xs-12">
                            {{ Form::submit('Add Permission', array('class' => 'btn btn-success btn-block btn-flat')) }}
                        </div>
                    </div>
                    <hr>
                    <div class="form-group-sm">
                        <div class="pull-left col-lg-3">
                            <a href="{{ route('roles.index') }}" class="btn-block btn btn-danger btn-flat">Go Back</a>
                        </div>
                    </div>
                    {!! FormFacade::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection

@section('page-scripts')


@endsection