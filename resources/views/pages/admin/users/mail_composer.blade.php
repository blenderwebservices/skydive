<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create Partner')

@section('subtitle', 'fill all the fields.')

@section('content')

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Main Notification Form</h3>
            </div>
            <div class="box-body">
                {!! FormFacade::open(array('route' => 'admin.users.partner.do'), ['role'=> 'form']) !!}
                {{ csrf_field() }}
                <div class="form-group">
                    <label for="last_name" class="control-label">Drop Zone</label>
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
                    <label for="userType" class="control-label">User Type</label>
                    <select class="form-control" name="userType">
                        <option value="partners">Partners</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="subject" class="control-label">Subject</label>
                    <input type="text" placeholder="Subject" name="subject">
                </div>
                <div class="form-group">
                    <label for="message" class="control-label">Message</label>
                    <textarea rows="4" name="message">
                    </textarea>
                </div>
                <div class="row">
                    <div class="col-xs-4 pull-left">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                        <div class="form-group">
                            <input type="checkbox" class="checkbox-inline" value="activate" name="activate">
                            <label for="activate" class="control-label"> Also Activate</label>
                            <p class="text-muted">Mark this to Activate the User on Registration</p>
                        </div>
                    </div>
                    <div class="col-xs-4 pull-right">
                        {{ Form::submit('Send Email', array('class' => 'btn btn-primary btn-block btn-flat','id'=>'submit-btn')) }}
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