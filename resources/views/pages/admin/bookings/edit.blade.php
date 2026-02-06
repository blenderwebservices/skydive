<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Booking #'.$b->code)

@section('subtitle', 'Booking Edit Data')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Editing Booking <b>{{ $b->code }}</b>
                        @if($b->is_pending!=false)
                            <span class="label label-warning">PENDING</span>
                        @endif
                    </h3>
                </div>
                <div class="box-body">
                    <h4 class="text-blue text-bold">Booking</h4>
                    <div class="row">
                        <div class="col-xs-12 col-sm-3">
                            <form class="" action="{{ route('bookings.changes.dropzone',[$b->id]) }}" method="POST">
                                {{ csrf_field() }}
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" disabled value="{{ $b->dropzone->name }}">
                                    <select name="dz" class="form-control">
                                        @foreach(\App\Dropzone::all() as $d)
                                            @if($d->id == $b->dropzone->id)
                                                <option value="{{$d->id}}" selected="selected">{{ $d->name }}</option>
                                            @else
                                                <option value="{{$d->id}}">{{ $d->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <button type="submit" class="btn btn-warning btn-flat">Update</button>
                                </div>
                            </form>
                            <div class="form-group">
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-1">
                            <div class="form-group">
                                <input type="text" class="form-control" disabled value="{{ $b->customers->count() }} Pax">
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-2">
                            <form class="form-inline" action="{{ route('bookings.changes.budget',[$b->id]) }}" method="POST">

                                {{ csrf_field() }}
                                <div class="form-group">
                                    <input type="text" class="form-control" value="" placeholder="BUDGET" name="budget">
                                    <button type="submit" class="btn btn-warning btn-flat">Update</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-xs-6 col-sm-2">
                            <form class="form-inline" action="{{ route('bookings.changes.promo',[$b->id]) }}" method="POST">

                                {{ csrf_field() }}
                                <div class="form-group">
                                    <input type="text" class="form-control" value="" placeholder="PROMO" name="promo">
                                    <button type="submit" class="btn btn-warning btn-flat">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <h4 class="text-blue text-bold">Jump</h4>
                    <div class="row">
                        <div class="col-xs-12 col-sm-3">
                            <form class="" action="{{ route('bookings.changes.jump',[$b->id]) }}" method="POST">
                                {{ csrf_field() }}
                                <div class="col-lg-8">
                                    <input type="text" class="form-control" disabled value="{{ $b->getJump()->description }}">
                                    <select name="jump" class="form-control">
                                        @foreach($b->dropzone->jumps as $j)
                                            @if($j->id == $b->getJump()->id)
                                                <option value="{{$j->id}}" selected="selected">{{ $j->description }} (${{ $j->desired_price }})</option>
                                            @else
                                                <option value="{{$j->id}}">{{ $j->description }} (${{ $j->desired_price }})</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4">
                                    <button type="submit" class="btn btn-warning btn-flat">Update</button>
                                </div>
                            </form>
                            <div class="form-group">
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-2">
                            <div class="form-group">
                                <input type="text" class="form-control" disabled value="{{ $b->jump_date->format('l d \o\f M, Y') }}">
                                <input type="text" class="form-control" disabled value="{{ $b->jump_time }}">
                            </div>
                            <a class="btn btn-warning btn-flat" href="{{ route('bookings.changes.schedule',[$b->id]) }}">Reschedule Booking</a>
                        </div>
                        <div class="col-xs-6 col-sm-2">

                        </div>
                    </div>

                    <h4 class="text-blue text-bold">Organizer</h4>
                    <div class="row">
                        <div class="col-xs-12">
                            <form class="" action="{{ route('bookings.changes.organizer',[$b->id]) }}" method="POST">
                                {{ csrf_field() }}
                                <div class="col-lg-3">
                                    <input type="text" class="form-control" placeholder="Name" name="org_name" value="{{ $b->org_name }}">
                                </div>
                                <div class="col-lg-3">
                                    <input type="text" class="form-control" placeholder="Email" name="org_email" value="{{ $b->org_email }}">
                                </div>
                                <div class="col-lg-3">
                                    <input type="text" class="form-control" placeholder="Phone" name="org_phone" value="{{ $b->org_phone }}">
                                </div>
                                <div class="col-lg-3">
                                    <button type="submit" class="btn btn-warning btn-flat">Update</button>
                                </div>
                            </form>
                            <div class="form-group">
                            </div>
                        </div>
                    </div>

                    <h4 class="text-blue text-bold">Jumpers</h4>
                    <div class="row">
                        <div class="col-xs-12">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Last Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Promo</th>
                                        <th>Budget</th>

                                        <th>Price</th>
                                        <th>
                                            <a class="btn btn-flat btn-sm btn-success" href="{{ route('bookings.add.customer',['bookings'=>$b->id]) }}"><i class="fa fa-plus-circle"></i> Customer</a>
                                        </th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Name</th>
                                        <th>Last Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Promo</th>
                                        <th>Budget</th>

                                        <th>Price</th>
                                        <th>
                                        </th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @foreach($b->customers as $c)

                                        @if($c->pivot->is_leader)
                                            <tr style="background-color: #e3ffec">
                                        @else
                                            <tr>
                                        @endif
                                            <form role="form" class="form-inline" method="POST" action="{{ route('bookings.change.customer',[$b->id, $c->id]) }}">
                                                {{ csrf_field() }}
                                            <td>
                                                <input type="text" class="form-control" value="{{ $c->first_name }}" name="first_name">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" value="{{ $c->last_name }}" name="last_name">
                                            </td>
                                            <td>
                                                <input type="email" class="form-control" value="{{ $c->email }}" name="email">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" value="{{ $c->phone }}" name="phone">
                                            </td>
                                            <td>
                                                @if(\App\Offer::find($c->pivot->clave_promo)==null and $c->pivot->clave_promo!=0)
                                                    <input type="text" class="form-control" value="{{ $c->pivot->clave_promo }}" name="clave_promo">
                                                @endif
                                                <select class="form-control" name="clave_promo">
                                                    <option value="0">N/A</option>
                                                    @foreach($b->dropzone->offers as $o)
                                                        @if($o->id == $c->pivot->clave_promo)
                                                            <option value="{{ $o->id }}" selected="selected">{{ $o->description }} - ${{ $o->price }}</option>
                                                        @else
                                                            <option value="{{ $o->id }}">{{ $o->description }} - ${{ $o->price }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" value="{{ $c->pivot->clave_budget }}" name="clave_budget">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control" value="{{ $c->pivot->has_price }}" name="has_price">
                                            </td>
                                            <td>
                                                <button class="btn btn-flat btn-sm btn-warning">Update</button>
                                                <a class="btn btn-flat btn-sm btn-danger" href="{{ route('bookings.sub.customer',['bookings'=>$b->id,'customers'=>$c->id]) }}"><i class="fa fa-trash"></i></a>
                                            </td>
                                            </form>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12">
                            <form role="form" action="{{ route('bookings.changes.comments',[$b->id]) }}" method="POST">
                                {{ csrf_field() }}
                                <div class="form-group">
                                    <label for="dropzone" class="control-label">Comments</label>
                                    <textarea class="form-control" name="comments" rows="2">{{ $b->comments }}</textarea>
                                    <button type="submit" class="btn btn-warning btn-flat">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('bookings.info',[$b->id]) }}" class="btn btn-danger btn-block btn-flat">Go Back to Info</a>
                        </div>
                        <!-- /.col -->
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
        </div>
    </div>



@endsection

@section('page-scripts')

    <script src="{{ asset('bower_components/moment/moment.js') }}"></script>
    <script src="{{ asset('bower_components/datetimepicker/build/js/bootstrap-datetimepicker.min.js') }}"></script>
    <link href="{{ asset('bower_components/datetimepicker/build/css/bootstrap-datetimepicker.min.css') }}"/>


    <script>
        $(function () {
            $('#jump_date').datetimepicker({
                format: 'DD-MM-YYYY'
            });

            $('#jump_time').datetimepicker({
                format: 'HH:mm',
                stepping: 15
            });

        });
    </script>
@endsection