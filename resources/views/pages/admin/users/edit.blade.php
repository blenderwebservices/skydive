<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Edit User')

@section('subtitle', 'Edit Necessary data')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form for User # {{ $user->id }}</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('users.update', $user->id) , 'method' => 'put'), ['role'=> 'form']) !!}
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label for="first_name" class="control-label">First name</label>
                        {{ FormFacade::text('first_name',$user->first_name, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="control-label">Last name</label>
                        {{ FormFacade::text('last_name',$user->last_name, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="email" class="control-label">Email</label>
                        {{ FormFacade::email('email', $user->email, array('class'=>'form-control') ) }}
                    </div>

                    <div class="form-group">
                        <label for="dropzone" class="control-label">Drop Zone</label>
                        <select class="form-control" name="dropzone">
                            <option value="0">All Drop zones</option>
                            @foreach(\App\Dropzone::all() as $dz)
                                <option value="{{ $dz->id }}"> {{ $dz->description }} </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('users.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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