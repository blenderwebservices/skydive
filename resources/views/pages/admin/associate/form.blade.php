<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create New Associate')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Associate Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'associate.new.do'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="first_name" class="control-label">First name</label>
                        {{ FormFacade::text('first_name',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="control-label">Last name</label>
                        {{ FormFacade::text('last_name',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="email" class="control-label">Email</label>
                        {{ FormFacade::email('email',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="phone" class="control-label">Phone</label>
                        {{ FormFacade::text('phone',null, array('class'=>'form-control') ) }}
                    </div>

                    <div class="form-group">
                        <label for="dropzone" class="control-label">Drop Zone</label>
                        <select name="dropzone" id="dropzone" class="form-control">
                            @foreach(\App\Dropzone::all() as $dz)
                                <option value="{{ $dz->id }}">{{ $dz->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="budget" class="control-label">Associate Tipe</label>
                        <select name="budget" id="budget" class="form-control">
                            <option value="STAFF">Staff</option>
                            <option value="DIVER">Diver</option>
                            <option value="FREQUENT">Frequent</option>
                        </select>
                    </div>
                    <div class="row">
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