<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Edit App Config')

@section('subtitle', 'Edit the necessary fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Edit Register #{{ $config->id }}</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('app-config.update',$config->id)), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group">
                        <label for="name" class="control-label">Name</label>
                        {{ FormFacade::text('name',$config->name, array('class'=>'form-control', 'disabled'=>'disabled') ) }}
                    </div>
                    <div class="form-group">
                        <label for="status" class="control-label">Status</label>
                        {{ FormFacade::select('status', array('ENABLED'=>'ENABLED', 'DISABLED'=>'DISABLED') , $config->status, array('class'=>'form-control')) }}
                    </div>
                    <div class="form-group">
                        <label for="options" class="control-label">Options</label>
                        {{ FormFacade::textarea('options',$config->options, array('class'=>'form-control', 'id'=> 'optionsTextArea', 'onblur'=>'prettifyOptions()') ) }}
                    </div>
                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('app-config.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
                        </div>
                        <div class="col-xs-4 pull-right">
                            {{ Form::submit('Edit', array('class' => 'btn btn-primary btn-block btn-flat','id'=>'submit-btn')) }}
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
        $( document ).ready(() => {
            prettifyOptions();
        });
        
        function prettifyOptions() {
            var x = document.getElementById("optionsTextArea");
            var obj = JSON.parse(x.value);
            var pretty = JSON.stringify(obj, undefined, 4);
            x.value = pretty;
        }
    </script>
@endsection