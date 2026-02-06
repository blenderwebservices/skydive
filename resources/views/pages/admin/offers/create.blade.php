<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create Offer')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'offers.store'), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="altitude" class="control-label">Code</label>
                        {{ FormFacade::text('code',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="description" class="control-label">Description</label>
                        {{ FormFacade::text('description',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="type" class="control-label">Benefit</label>
                        {{ FormFacade::text('type',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="desired_price" class="control-label">Price</label>
                        {{ FormFacade::text('price',null, array('class'=>'form-control') ) }}
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('offers.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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

    </script>
@endsection