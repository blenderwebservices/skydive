<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create App Config')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'app-config.store'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="name" class="control-label">Name</label>
                        {{ FormFacade::text('name',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="status" class="control-label">Status</label>
                        {{ FormFacade::select('status', array('ENABLED'=>'ENABLED', 'DISABLED'=>'DISABLED') , null, array('class'=>'form-control')) }}
                    </div>
                    <div class="form-group">
                        <label for="options" class="control-label">Options</label>
                        {{ FormFacade::textarea('options', '{"dummy": "option"}', array('class'=>'form-control', 'id'=> 'optionsTextArea', 'onblur'=>'prettifyOptions()') ) }}
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('app-config.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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