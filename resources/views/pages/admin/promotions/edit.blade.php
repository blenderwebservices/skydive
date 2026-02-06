<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Edit Promotions')

@section('subtitle', 'Edit Necessary Data')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form for Promotion #{{ $r->id }}</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array( 'route' => array('promotions.update', $r->id)), ['role'=> 'form']) !!}
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="form-group">
                                <label for="dropzone_id" class="form-label">Drop Zone</label>
                                <select name="dropzone_id" id="dropzone_id" class="form-control">
                                    <option value="0">All Drop Zones</option>
                                    <optgroup label="Current Drop Zones">
                                        @foreach(\App\Dropzone::all() as $d)
                                            @if($d->id==$r->dropzone_id)
                                                <option selected="selected" value="{{ $d->id }}"> {{ $d->name }}</option>
                                            @else
                                                <option value="{{ $d->id }}"> {{ $d->name }}</option>
                                            @endif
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
                                {{ FormFacade::number('min_pax',$r->min_pax, array('class'=>'form-control') ) }}
                                {{ FormFacade::text('code',$r->code, array('class'=>'form-control','style'=>'display:none;') ) }}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="max_pax" class="control-label">Maximum Passengers</label>
                                {{ FormFacade::number('max_pax',$r->max_pax, array('class'=>'form-control') ) }}
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="is_active_from" class="control-label">
                                    Is Active From
                                    {{ FormFacade::date('is_active_from',$r->is_active_from, array('class'=>'form-control') ) }}
                                </label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="is_active_to" class="control-label">
                                    Is Active To
                                    {{ FormFacade::date('is_active_to',$r->is_active_to, array('class'=>'form-control') ) }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="name" class="control-label">Mail Template</label>
                                {{ FormFacade::text('template_mail',$r->template_mail, array('class'=>'form-control') ) }}
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <div class="form-group">
                                <label for="slug" class="control-label">Invite Template</label>
                                {{ FormFacade::text('template_invite',$r->template_invite, array('class'=>'form-control') ) }}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('promotions.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                        </div>
                        <div class="col-xs-4 pull-right">
                            {{ Form::submit('Edit', array('class' => 'btn btn-primary btn-block btn-flat')) }}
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