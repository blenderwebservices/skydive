<?php
use Collective\Html\FormFacade;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
?>

@extends('layouts.admin')

@section('title', 'Booking #'.$b->code)

@section('subtitle', 'Booking Data')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Information Booking <b>#{{ $b->code }}</b>
                        @if($b->is_pending==true)
                            <span class="label label-warning">PENDING</span>
                        @endif
                    </h3>
                </div>
                <div class="box-body">

                    <div class="row">
                        <div class="col-xs-12 col-md-6">
                            <h4 class="text-blue text-bold">Booking Details</h4>
                            <table class="table table-hover table-responsive">
                                <tr>
                                    <th class="col-xs-4">Booking Code</th>
                                    <td><b>{{ $b->code }}</b></td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Dropzone</th>
                                    <td>{{ $b->dropzone->name }}</td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Booking Date</th>
                                    <td>{{ $b->created_at->format('l d \o\f M, Y') }}</td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Sold By</th>
                                    @if($b->seller!=null)
                                        <td>{{ $b->seller->first_name.' '.$b->seller->last_name }} <b>{{$b->seller->email}}</b></td>
                                    @endif
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Budget</th>
                                    <td>{{ $b->budget }}</td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Status</th>
                                    <td>

                                        @If($b->customers_jumped==true)
                                            <span class="label label-success" >JUMPED {{$b->customers_qty}}/{{$b->customers->count()}}</span>
                                        @endif
                                        <br />
                                        @if($b->is_confirmed==3)
                                            <span class="label label-success" style="background-color: darkgreen !important;">Confirmed</span>
                                        @elseif($b->is_confirmed==2)
                                            <span class="label label-success" style="background-color: yellowgreen !important;">Confirmed</span>
                                        @elseif($b->is_confirmed==1)
                                            <span class="label label-warning">Confirmed</span>
                                        @else
                                            <span class="label label-danger">Unconfirmed</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-xs-12 col-md-6">
                            <h4 class="text-blue text-bold">Jump Details</h4>
                            <table class="table table-hover table-responsive">
                                <tr>
                                    <th class="col-xs-4">Jump Type</th>
                                    <td>{{ $b->getJump()->description }}</td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Jump Date</th>
                                    <td>{{ $b->jump_date->format('l d \o\f M, Y') }}</td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Jump Time</th>
                                    <td>{{ $b->jump_time }}</td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Jumpers</th>
                                    <td>{{ $b->customers->count() }} People</td>
                                </tr>
                            </table>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-xs-12 col-md-6">
                            <h4 class="text-blue text-bold">Organizer</h4>
                            <table class="table table-hover table-responsive">
                                <tr>
                                    <th class="col-xs-4">Organizer Name</th>
                                    <td>{{ $b->org_name }}</td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Organizer Email</th>
                                    <td>{{ $b->org_email}}</td>
                                </tr>
                                <tr>
                                    <th class="col-xs-4">Organizer Phone</th>
                                    <td>{{ $b->org_phone }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-xs-12 col-md-6">
                            <h4 class="text-blue text-bold">Referral Info</h4>
                            <table class="table table-hover table-responsive">
                                @if($b->getReferralBySon()!=null)
                                    <tr>
                                        <th class="col-xs-4">Referred by:</th>
                                        <td>
                                            (<a href="{{ route('bookings.info',[$b->getParentBooking()->id]) }}">
                                                {{ $b->getParentBooking()->code }}
                                            </a>)
                                            - {{ $b->getParentBooking()->org_name }}
                                        </td>
                                    </tr>
                                @endif
                                @if(count($b->getChildReferrals()) > 0)
                                <tr>
                                    <th class="col-xs-4">Children:</th>
                                    <td>
                                        @foreach ($b->getChildReferrals() as $child)
                                            (<a href="{{ route('bookings.info',[$child->id]) }}">
                                                {{ $child->code }}
                                            </a>)
                                            - {{ $child->organizer }} <br />
                                        @endforeach
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <h4 class="text-blue text-bold">Customer Details</h4>
                            <table class="table table-responsive">
                                <thead>
                                <tr>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Package</th>
                                    <th>Promo</th>
                                    <th>Deposit</th>
                                    <th>Price</th>
                                </tr>
                                </thead>
                                <tfoot>
                                <tr>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Package</th>
                                    <th>Promo</th>
                                    <th>Deposit</th>
                                    <th>Price</th>
                                </tr>
                                </tfoot>
                                <tbody>
                                @foreach($b->customers as $c)
                                    @if($c->pivot->is_leader)
                                        <tr style="background-color: #e3ffec">
                                    @else
                                        <tr>
                                            @endif
                                            <td>
                                                {{ $c->first_name.' '.$c->last_name }}
                                            </td>
                                            <td>
                                                {{ $c->email }}
                                            </td>
                                            <td>
                                                {{ $c->phone }}
                                            </td>
                                            <td>
                                                @if($c->pivot->multimedia_id!=null)
                                                    {{ \App\Multimedia::find($c->pivot->multimedia_id)->description }}
                                                @else
                                                    No Package
                                                @endif
                                            </td>
                                            <td>
                                                @if($c->pivot->clave_promo!="0")
                                                    @if(\App\Offer::find($c->pivot->clave_promo)!=null)
                                                        {{ \App\Offer::find($c->pivot->clave_promo)->code }}
                                                    @else
                                                        {{ $c->pivot->clave_promo }}
                                                    @endif
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                @if($c->pivot->has_deposit!=null)
                                                    {{ $c->pivot->has_deposit }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                @if($c->pivot->has_price!=null)
                                                    {{ $c->pivot->has_price }}
                                                @else
                                                    {{ $b->getJump()->desired_price }}
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if(Sentinel::inRole('staff-seller') && $b->confirmed==0)
                        <div class="row">
                            <div class="col-xs-12 col-sm-4">
                                <form method="post" action="{{ route('bookings.info.payments.confirm',[$b->id]) }}">
                                    {{ csrf_field() }}
                                    <input type="radio" name="status" value="2" checked="checked" style="display:none">
                                    <input type="submit" class="btn btn-flat btn-block btn-warning" value="Force Confirmation">
                                </form>
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-xs-12">
                            <h4 class="text-blue text-bold">Payment Details</h4>
                            <table class="table table-hover table-responsive">
                                <thead>
                                <tr>
                                    <th>Datetime</th>
                                    <th>Type</th>
                                    <th>Reference</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($b->payments as $p)
                                    <tr>
                                        <td>
                                            {{ $p->created_at->format('l d-M-Y') }}
                                        </td>
                                        <td>{{ $p->type }}</td>
                                        <td>{{ $p->transaction_string }}</td>
                                        <td>{{ $p->concept }}</td>
                                        <td>$ {{ $p->amount }}</td>

                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr class="success">
                                    <th>Total</th>
                                    <td colspan="5">$ {{ $b->getPaymentsTotal() }}</td>
                                </tr>
                                <tr>
                                    @if(Sentinel::inRole('payment-access') && $b->canBeModified())
                                        <td colspan="6"><a href="{{ route('bookings.info.payments',['bookings'=>$b->id]) }}" class="btn btn-sm btn-flat btn-block btn-success"><i class="fa fa-plus"></i>Payment</a></td>
                                    @endif
                                </tr>
                                </tfoot>
                            </table>
                            @if($b->payments->count() > 0 && $b->canBeModified())
                                <form action="{{ route('bookings.info.payments.send-mail',[$b->id]) }}" method="post">
                                    {{ csrf_field() }}
                                    <div class="col-xs-4 pull-right">
                                        {{ Form::submit('Send Payment Confirmation', array('class' => 'btn btn-info btn-block btn-flat')) }}
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('bookings.view.date',[$b->dropzone_id,$b->jump_date->format('Y-m-d')]) }}" class="btn btn-danger btn-block btn-flat">Back to Bookings</a>
                        </div>
                        @if($b->canBeModified())
                        <div class="col-xs-4">
                            @if($b->is_pending==true)
                                @if($b->budget=='SS')
                                    <div style="padding:0;" class="col-xs-12 col-md-6">
                                        <a href="{{ route('bookings.info.secondjump.send-mail',[$b->id]) }}" class="btn btn-info btn-block btn-flat">Send SS Mail</a>
                                    </div>
                                    <div style="padding:0;" class="col-xs-12 col-md-6">
                                            <a href="{{ route('bookings.info.secondjump.send-mail',[$b->id]) }}" class="btn btn-info btn-block btn-flat">Send Payment Conf.</a>
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('bookings.info.send-mail',[$b->id]) }}" class="btn btn-info btn-block btn-flat">Re-Send Reservation Email</a>
                            @endif
                        </div>
                        @if(Sentinel::getUser()->hasAccess('admin.bookings.edit'))
                        <div class="col-xs-4 pull-right">
                            <a href="{{ route('bookings.edit',[$b->id]) }}" class="btn btn-warning btn-block btn-flat">Edit Booking</a>
                        </div>
                        @endif
                        @endif
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
        </div>
    </div>



@endsection

@section('page-scripts')
@endsection