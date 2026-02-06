<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', ' 2ND JUMP Bookings')

@section('subtitle', 'All 2ND JUMP Bookings')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    {!! FormFacade::open(array('route' => 'secondjump.main.do','onsubmit'=>'return confirm("Verifiy the data of the Form, $200MXN Received?");'), ['role'=> 'form']) !!}
                    <div class="form-group">
                        <label for="first_name" class="control-label">First name</label>
                        {{ FormFacade::text('first_name',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="last_name" class="control-label">Last name</label>
                        {{ FormFacade::text('last_name',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="email" class="control-label">Email</label>
                        {{ FormFacade::email('email',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="phone" class="control-label">Phone</label>
                        {{ FormFacade::text('phone',null, array('class'=>'form-control') ) }}
                    </div>
                    <div class="form-group">
                        <label for="phone" class="control-label">Due Date</label>
                        {{ FormFacade::text('due-date',\Carbon\Carbon::now()->addYear()->format('d M Y'), array('class'=>'form-control','disabled'=>'disabled') ) }}
                    </div>

                    <div class="form-group">
                        <label for="dropzone" class="control-label">Drop Zone</label>
                        <select name="dropzone" id="dropzone" class="form-control">
                            <option value="{{ $dz->id }}">{{ $dz->name }}</option>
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
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3>
                        Past Week Registers
                    </h3>
                </div>
                <div style="overflow:auto;" class="box-body">
                    <table id="table-all" class="display compact" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <td>Code</td>
                            <td>Due Date</td>
                            <td>People</td>
                            <td>Created At</td>
                            <td>Actions</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Code</td>
                            <td>Due Date</td>
                            <td>People</td>
                            <td>Created At</td>
                            <td>Actions</td>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($bookings as $b)
                            <tr>
                                <td>{{ $b->code }}</td>
                                <td>
                                    {{ $b->jump_date->format('d-M-Y') }}
                                </td>
                                <td>
                                    @if($b->org_name)
                                        {{ $b->org_name }}<br />
                                        {{ $b->org_phone }}<br />
                                        {{ $b->org_email }}
                                    @endif
                                </td>
                                <td>
                                    {{ $b->budget.' / '.$b->created_at }}
                                </td>
                                @If($b->customers_jumped==true)
                                    <br><span class="label label-warning" >JUMPED</span>
                                @endif
                                <td>
                                    @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('agencies'))
                                    <div class="btn-group-sm">
                                        <a href="{{ route('bookings.info',['bookings'=>$b->id]) }}" class="btn btn-sm btn-info">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <a href="{{ route('bookings.destroy',['bookings'=>$b->id]) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete the booking ?');">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </div>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('page-scripts')

    <link href="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#table-all').DataTable();
        } );
    </script>
@endsection