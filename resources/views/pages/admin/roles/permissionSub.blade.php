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
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('roles.subPermissionDo',$role->id)), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                        <div class="row">
                            <div class="col-md-6 col-xs-12">
                                <select name="permission" size="30" class="form-control form-inline">
                                    @foreach(array_keys($role->permissions) as $p)
                                        <option value="{{$p}}">{{ $p }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 col-xs-12">
                                {{ Form::submit('Remove Permission', array('class' => 'btn-block btn btn-warning btn-flat')) }}
                            </div>
                        </div>
                        <hr>
                        <div class="row">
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