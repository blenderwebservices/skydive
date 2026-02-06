<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Edit Dropzone')

@section('subtitle', 'Edit Required Data.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Edit Dropzone #{{ $dz->id }}</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('dropzones.update', $dz->id) , 'method' => 'put'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <div class="form-group">
                        <label for="name" class="control-label">Name</label>
                        {{ FormFacade::text('name',$dz->name, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="description" class="control-label">Description</label>
                        {{ FormFacade::text('description',$dz->description, array('class'=>'form-control') ) }}
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('dropzones.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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

    </script>
@endsection