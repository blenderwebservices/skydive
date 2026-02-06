<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Send Email Bulk')

@section('subtitle', 'fill all the fields.')

@section('content')

<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Main Notification Form</h3>
            </div>
            <div class="box-body">
                {!! FormFacade::open(array('route' => 'users.email.form.do'), ['role'=> 'form']) !!}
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
                    <div class="row">
                        <div class="col-xs-12">
                            <label for="subject" class="control-label">Subject</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <input type="text" placeholder="Subject" name="subject">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-xs-12">
                            <label for="message" class="control-label">Message</label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <textarea rows="6" name="message" style="width: 100%"></textarea>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-xs-4 pull-left">
                        <a href="{{ route('users.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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