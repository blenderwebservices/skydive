<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Edit Offer')

@section('subtitle', 'Edit the necessary fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Edit Register #{{ $offer->id }}</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('offers.update',$offer->id)), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <div class="form-group">
                        <label for="altitude" class="control-label">Code</label>
                        {{ FormFacade::text('code',$offer->code, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="description" class="control-label">Description</label>
                        {{ FormFacade::text('description',$offer->description, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="type" class="control-label">Benefit</label>
                        {{ FormFacade::text('type',$offer->type, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="desired_price" class="control-label">Price</label>
                        {{ FormFacade::text('price',$offer->price, array('class'=>'form-control') ) }}
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('offers.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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