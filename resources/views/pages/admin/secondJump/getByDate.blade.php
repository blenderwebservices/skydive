<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create New Second Jump Register')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Download Second Jumps File</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'secondjump.get.form'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}

                    <div class="form-group">
                        <label for="phone" class="control-label">Start Range</label>
                        {{ FormFacade::text('due-date-start',\Carbon\Carbon::now()->format('d-m-Y'), array('class'=>'form-control') ) }}
                    </div>

                    <div class="form-group">
                        <label for="phone" class="control-label">End Range</label>
                        {{ FormFacade::text('due-date-end',\Carbon\Carbon::now()->format('d-m-Y'), array('class'=>'form-control') ) }}
                    </div>

                    <div class="form-group">
                        <label for="dropzone" class="control-label">Drop Zone</label>
                        <select name="dropzone" id="dropzone" class="form-control">
                            @foreach(\App\Dropzone::all() as $dz)
                                <option value="{{ $dz->id }}">{{ $dz->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-right">
                            {{ Form::submit('Download File', array('class' => 'btn btn-info btn-block btn-flat','id'=>'submit-btn')) }}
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