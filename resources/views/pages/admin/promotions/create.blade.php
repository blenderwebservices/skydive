<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create New Promotion')

@section('subtitle', 'Fill all the data')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'promotions.store'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="form-group">
                                <label for="dropzone_id" class="form-label">Drop Zone</label>
                                <select name="dropzone_id" id="dropzone_id" class="form-control">
                                    <option value="0">All Drop Zones</option>
                                    <optgroup label="Current Drop Zones">
                                        @foreach(\App\Dropzone::all() as $d)
                                            <option value="{{ $d->id }}"> {{ $d->name }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="min_pax" class="control-label">Minimum Passengers</label>
                                {{ FormFacade::number('min_pax',null, array('class'=>'form-control') ) }}
                                {{ FormFacade::text('code',str_random(6), array('class'=>'form-control','style'=>'display:none;') ) }}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="max_pax" class="control-label">Maximum Passengers</label>
                                {{ FormFacade::number('max_pax',null, array('class'=>'form-control') ) }}
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="is_active_from" class="control-label">
                                    Is Active From
                                    {{ FormFacade::date('is_active_from',null, array('class'=>'form-control') ) }}
                                </label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="is_active_to" class="control-label">
                                    Is Active To
                                    {{ FormFacade::date('is_active_to',null, array('class'=>'form-control') ) }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="name" class="control-label">Mail Template</label>
                                {{ FormFacade::text('template_mail',null, array('class'=>'form-control') ) }}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="slug" class="control-label">Invite Template</label>
                                {{ FormFacade::text('template_invite',null, array('class'=>'form-control') ) }}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('promotions.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                        </div>
                        <div class="col-xs-4 pull-right">
                            {{ Form::submit('Register', array('class' => 'btn btn-primary btn-block btn-flat')) }}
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

@endsection