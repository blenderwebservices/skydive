<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create Partner')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Partner Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'users.partner.do'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="first_name" class="control-label">Contact</label>
                        {{ FormFacade::text('first_name',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="control-label">Agency Name</label>
                        {{ FormFacade::text('last_name',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="control-label">Agency Fee</label>
                        {{ FormFacade::text('fee',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="control-label">Drop Zone Assignment</label>
                        <select class="form-control" name="dropzone">
                            <option value="0">All drop zones</option>
                            <optgroup label="Currently Active">
                                @foreach(\App\Dropzone::all() as $dz)
                                    <option value="{{$dz->id}}">{{ $dz->name }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="email" class="control-label">Email</label>
                        {{ FormFacade::email('email',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="password" class="control-label">Password</label>
                        {{ FormFacade::password('password',array('class'=>'form-control') ) }}
                    </div>
                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('users.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                            <div class="form-group">
                                <input type="checkbox" class="checkbox-inline" value="activate" name="activate" checked>
                                <label for="activate" class="control-label"> Also Activate</label>
                                <p class="text-muted">Mark this to Activate the User on Registration</p>
                            </div>
                        </div>
                        <div class="col-xs-4 pull-right">
                            {{ Form::submit('Register', array('class' => 'btn btn-primary btn-block btn-flat','id'=>'submit-btn')) }}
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