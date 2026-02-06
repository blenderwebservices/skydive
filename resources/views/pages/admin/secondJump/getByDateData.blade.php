<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create New Second Jump Register')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Second Jump Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'secondjump.get.form'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}

                    <div class="form-group">
                        <label for="phone" class="control-label">Start Range</label>
                        {{ FormFacade::text('due-date',\Carbon\Carbon::now()->addYear()->format('d M Y'), array('class'=>'form-control') ) }}
                    </div>

                    <div class="form-group">
                        <label for="phone" class="control-label">End Range</label>
                        {{ FormFacade::text('due-date',\Carbon\Carbon::now()->addYear()->format('d M Y'), array('class'=>'form-control') ) }}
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