<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Edit Role')

@section('subtitle', 'Edit Necessary Data')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form for Role #{{ $r->id }}</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array( 'route' => array('roles.update', $r->id)), ['role'=> 'form']) !!}
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="name" class="control-label">Name</label>
                        {{ FormFacade::text('name',$r->name, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="slug" class="control-label">Slug</label>
                        {{ FormFacade::text('slug',$r->slug, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        @foreach($r->permissions as $p)
                            <p>{{ $p }}</p>
                        @endforeach
                    </div>
                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('roles.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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