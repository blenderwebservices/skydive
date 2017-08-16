<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Add Payment to Booking #'.$b->code)

@section('subtitle', 'Please complete all fields.')

@section('content')

    <div class="row">
        <div class="col-xs-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Adding Payments to Booking <b>#{{ $b->id }}</b> | Code #<b>{{ $b->code }}</b></h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12">
                            <h5 class="text-blue text-bold">Booking Detail</h5>
                            <table class="table table-responsive table-bordered">
                                <thead>
                                    <tr>
                                        <td>Hour</td>
                                        <td>Code</td>
                                        <td>Jump type</td>
                                        <td>Status</td>
                                        <td>Pax</td>
                                        <td>Customer Data</td>
                                        <td>Phone</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            {{ \Carbon\Carbon::parse($b->jump_time)->format('h:i') }}
                                        </td>
                                        <td style="max-width: 10%;">
                                            {{ $b->code }}
                                        </td>
                                        <td>
                                            {{ $b->getJump()->altitude }}
                                        </td>
                                        <td style="text-align:center; max-width: 10%;">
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
                                        <td style="text-align: center;">
                                            <b>{{ $b->customers->count() }}</b>
                                        </td>
                                        @if($b->getLeader()!=null)
                                            <td>
                                                {{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name}}
                                                @if($b->customers->count()>1)
                                                    <table border="0" width="100%">
                                                        @foreach($b->customers as $c)
                                                            @if($c->pivot->clave_promo!=null )
                                                                <tr style="font-size: 12px;">
                                                                    <td style="width: 60%;">{{ $c->first_name.' '.$c->last_name }}</td>
                                                                    <td style="width: 20%;">{{ $c->pivot->clave_promo }}</td>
                                                                    <td style="width: 20%;"> $
                                                                        @if($c->pivot->has_price!=null)
                                                                            {{ $c->pivot->has_price }}
                                                                        @else
                                                                            {{ $b->getJump()->desired_price }}
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </table>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $b->getLeader()->phone }}
                                            </td>
                                        @else
                                            <td>
                                                @foreach($b->customers as $cus)
                                                    {{ $cus->first_name.' '.$cus->last_name}}
                                                @endforeach
                                            </td>
                                            <td>N/A</td>
                                        @endif
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <table class="table table-responsive table-bordered">
                                <tr>
                                    <td>Total Deposits:</td>
                                    <td>$ {{ $b->getDepositTotal() }}</td>
                                </tr>
                                <tr>
                                    <td>Total Reservation:</td>
                                    <td>$ {{ $b->getReservationTotal() }}</td>
                                </tr>
                                <tr>
                                    <td>Payments: </td>
                                    @if($b->getPaymentsTotal()>=$b->getDepositTotal())
                                    <td style="background-color: green; color: black;">
                                    @elseif ($b->getPaymentsTotal()>0)
                                    <td style="background-color: orange; color: black;">
                                    @else
                                    <td style="background-color: indianred; color: black;">
                                    @endif
                                    $ {{ $b->getPaymentsTotal() }}</td>
                                </tr>
                                <tr>
                                    <td>Debts: </td>
                                    <td>$ {{ $b->getReservationDiff() }}</td>
                                </tr>
                            </table>
                            <table>
                                <tr>Send Oxxo Request</tr>
                                <tr>
                                    <form method="POST" action="{{ route('admin.bookings.info.payments.oxxo',[$b->id]) }}">
                                        {{ csrf_field() }}
                                        <td>
                                            <input placeholder="Amount $ MXN" type="number" name="amount" class="form-control">
                                        </td>
                                        <td>
                                            <button type="submit" class="btn btn-sm btn-flat btn-success">
                                                Send Request Mail
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            </table>
                        </div>
                        <div class="col-xs-12 col-sm-6">
                            <h5 class="text-blue text-bold">Change Booking Status</h5>
                            <form method="post" action="{{ route('admin.bookings.info.payments.confirm',[$b->id]) }}">
                                {{ csrf_field() }}
                                <table class="table table-responsive ">
                                    <tr>
                                        <td>
                                            @if($b->is_confirmed==0)
                                                <input type="radio" name="status" value="0" checked="checked">
                                            @else
                                                <input type="radio" name="status" value="0">
                                            @endif
                                        </td>
                                        <td>
                                            Unconfirmed
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            @if($b->is_confirmed==1)
                                                <input type="radio" name="status" value="1" checked="checked">
                                            @else
                                                <input type="radio" name="status" value="1">
                                            @endif
                                        </td>
                                        <td>
                                            Less Than 50%
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            @if($b->is_confirmed==2)
                                                <input type="radio" name="status" value="2" checked="checked">
                                            @else
                                                <input type="radio" name="status" value="2">
                                            @endif
                                        </td>
                                        <td>
                                            50% or more
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            @if($b->is_confirmed==3)
                                                <input type="radio" name="status" value="3" checked="checked">
                                            @else
                                                <input type="radio" name="status" value="3">
                                            @endif
                                        </td>
                                        <td>
                                            Confirmed
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><input type="submit" class="btn btn-flat btn-block btn-default" value="Update"></td>
                                    </tr>
                                </table>
                            </form>
                        </div>
                    </div>

                    <h4 class="text-blue text-bold">Payments</h4>
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="form-group">
                                <textarea name="excel_data" style="" class="form-control"></textarea><br>
                                <input type="button" class="btn btn-block btn-default btn-flat" onclick="javascript:generateTable()" value="Fill Table"/>
                            </div>
                        </div>

                        <div class="col-xs-12">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Reference</th>
                                    <th>Description</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Currency</th>
                                    <th>
                                    </th>
                                </tr>
                                </thead>
                                <tfoot>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Reference</th>
                                    <th>Description</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Currency</th>
                                    <th></th>
                                </tr>
                                </tfoot>
                                <tbody id="excel-table">
                                <tr></tr>
                                @if($b->getPayments()->count()!=0)
                                    @foreach($b->getPayments() as $p)
                                        <tr>
                                            <td>{{ $p->created_at->format('l d-M-Y') }}</td>
                                            <td>{{ $p->transaction_string }}</td>
                                            <td>{{ $p->concept }}</td>
                                            <td>{{ $p->type }}</td>
                                            <td>{{ $p->amount }}</td>
                                            <td>{{ $p->currency }}</td>
                                            <td>
                                                <a href="{{ route('admin.bookings.info.payments.delete',[$b->id,$p->id])}}" class="btn btn-sm btn-flat btn-block btn-danger">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                                <tr></tr>
                                <tr>
                                    <form method="post" action="{{ route('admin.bookings.info.payments.do', [$b->id]) }}">
                                        {{ csrf_field() }}
                                        <td><input type="text" class="form-control" placeholder="Date" name="date" id="date"></td>
                                        <td><input type="text" class="form-control" placeholder="Reference" name="reference" id="reference"></td>
                                        <td><input type="text" class="form-control" placeholder="Description" name="description" id="description"></td>
                                        <td><input type="text" class="form-control" placeholder="Method" name="method" id="method"></td>
                                        <td><input type="text" class="form-control" placeholder="Amount" name="amount" id="amount"></td>
                                        <td>
                                            <select class="form-control" name="currency">
                                                <option value="MXN">MXN</option>
                                            </select>
                                        </td>
                                        <td>{{ Form::submit('Add Payment', array('class' => 'btn btn-sm btn-success btn-block btn-flat')) }}</td>
                                    </form>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-4 pull-left">
                            <a href="{{ route('admin.bookings.info',[$b->id]) }}" class="btn btn-danger btn-block btn-flat">Go Back to Info</a>
                        </div>
                        <form action="{{ route('admin.bookings.info.payments.send-mail',[$b->id]) }}" method="post">
                            {{ csrf_field() }}
                            <div class="col-xs-4">
                                <div class="checkbox pull-right">
                                    <label style="background-color: orange; color: navy; font-weight: bold;">
                                        <input type="checkbox" name="sms-confirmation" value="sms-confirmation">Send a SMS confirmation message
                                    </label>
                                </div>
                            </div>
                            <div class="col-xs-4 pull-right">
                                {{ Form::submit('Send Payment Confirmation', array('class' => 'btn btn-info btn-block btn-flat')) }}
                            </div>
                        </form>
                        <!-- /.col -->
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
        </div>
    </div>



@endsection

@section('page-scripts')
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
    <script>
        $('#date').datepicker();

        function generateTable() {
            var data = $('textarea[name=excel_data]').val();
            var rows = data.split("\n");

            for(var y in rows) {
                var cells = rows[y].split("\t");
                var counter = 0;
                for(var x in cells) {
                    counter++;
                    switch (counter){
                        case 1:
                            document.getElementById("date").value = cells[x];
                            break;
                        case 2:
                            document.getElementById("description").value = cells[x];
                            break;
                        case 3:
                            str1 = cells[x];
                            str1 = str1.replace (/,/g, "");
                            str1 = str1.trim(str1);
                            document.getElementById("amount").value = str1;
                            break;
                        case 4:
                            //document.getElementById("reference").value = cells[x];
                            break;
                        case 5:
                            document.getElementById("reference").value = cells[x];
                            break;
                        default:
                            break;

                    }
                }
            }
            document.getElementById("reference").value;
        }

    </script>
@endsection