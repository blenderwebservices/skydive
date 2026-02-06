<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Create Customer')

@section('subtitle', 'fill all the fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Form</h3>
                </div>
                <div class="box-body">
                    {!! FormFacade::open(array('route' => array('customers.update', $cus->id)), ['role'=> 'form']) !!}
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group">
                        <label for="first_name" class="control-label">First Name</label>
                        {{ FormFacade::text('first_name',$cus->first_name, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="control-label">Last Name</label>
                        {{ FormFacade::text('last_name',$cus->last_name, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="identification" class="control-label">Identification Number</label>
                        {{ FormFacade::text('identification',$cus->identification, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="email" class="control-label">Email</label>
                        {{ FormFacade::text('email',$cus->email, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="phone" class="control-label">Phone</label>
                        {{ FormFacade::text('phone',$cus->phone, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="phone_work" class="control-label">Phone Work</label>
                        {{ FormFacade::text('phone_work',$cus->phone_work, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="phone_mobile" class="control-label">Phone Mobile</label>
                        {{ FormFacade::text('phone_mobile',$cus->phone_mobile, array('class'=>'form-control') ) }}
                    </div>

                    <div class="form-group">
                        <label for="user_id" class="control-label">Associate User to Customer</label>
                        @if($cus->user!=null)
                        {{ FormFacade::text('phone_mobile', '('.$cus->user->id.') -'.$cus->user->email.' ', array('class'=>'form-control', 'disabled' => 'disabled') ) }}
                        @endif
                        <select class="form-control" name="user_id">
                            @if($cus->user!=null)
                                <option value="0">Disassociate</option>
                            @endif
                            @foreach(\App\User::all() as $u)
                                <option value="{{ $u->id }}">({{$u->id}}) {{ $u->email }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('customers.index') }}" class="btn btn-danger btn-block btn-flat">Go Back</a>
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