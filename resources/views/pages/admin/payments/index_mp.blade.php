

@extends('layouts.admin')

@section('title', 'Mercado Pago Payments')

@section('subtitle', 'All Bookings data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    @if($verified==null)
                        <a href="{{ route('payments.mercadopago',[1]) }}" class="btn btn-flat btn-sm btn-success">Show Conciliated</a>
                    @else
                        <a href="{{ route('payments.mercadopago') }}" class="btn btn-flat btn-sm btn-warning">Hide Conciliated</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    <table style="font-size: .9em;" id="table-all" class="display compact" cellspacing="0" width="100%" >
                        <thead>
                            <tr>
                                <td>Booking Code</td>
                                <td>Date & Time</td>
                                <td>Parent</td>
                                <td>Type</td>
                                <td>Description</td>
                                <td>Method</td>
                                <td>Amount</td>
                                <td>Conciliated</td>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td>Booking Code</td>
                                <td>Date & Time</td>
                                <td>Parent</td>
                                <td>Type</td>
                                <td>Description</td>
                                <td>Method</td>
                                <td>Amount</td>
                                <td>Conciliated</td>
                            </tr>
                        </tfoot>
                        <tbody>
                        @foreach($payments as $p)
                        <tr>
                            <td>
                                <a href="{{ route('bookings.info',[$p->booking_id]) }}">
                                    {{ $p->booking->code }}
                                </a>
                            </td>
                            <td>{{ $p->created_at->format('Y-m-d H:i:s') }}</td>
                            <td>
                                @if($p->booking->getReferralBySon()!=null)
                                    <a href="{{ route('bookings.info',[$p->booking->getParentBooking()->id]) }}">
                                        {{ $p->booking->getParentBooking()->code }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $p->type }}</td>
                            <td>{{ $p->concept }}</td>
                            <td>{{ $p->transaction_string }}</td>
                            <td>$ {{ number_format($p->amount, 2, '.', ',')}} {{ $p->currency }}</td>
                            <td>
                                @if($p->is_conciliated!=true)
                                @else
                                    by {{ $p->conciliatedBy()->email }}
                                @endif

                                @if($p->is_conciliated!=true)
                                    @if(strpos($p->transaction_string, 'in_process') !== false)
                                        <button type="button" class="btn btn-sm btn-flat btn-primary " data-toggle="modal" data-target="#modal{{$p->id}}">
                                            <i class="fa fa-exclamation" style=" vertical-align: middle;" aria-hidden="true"></i>&nbsp;Action
                                        </button>
                                            <div class="modal fade" id="modal{{$p->id}}">
                                                <div class="modal-dialog ">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                            <h4 class="modal-title">Payment #{{$p->id}}</h4>
                                                        </div>
                                                        <div class="modal-body">
                                                            Chose one action...
                                                        </div>
                                                        <div class="modal-footer">
                                                            <a href="{{route('payments.conciliate.decline',[$p->id])}}" class="btn btn-danger pull-left" style="margin: 0">
                                                                <i class="fa fa-3x fa-times" style=" vertical-align: middle;" aria-hidden="true"></i>
                                                                Rejected
                                                            </a>
                                                            <a href="{{route('payments.conciliate.verify',[$p->id])}}" class="btn btn-success pull-right" style="margin: 0">
                                                                <i class="fa fa-3x fa-check" style=" vertical-align: middle;" aria-hidden="true"></i>
                                                                Approved
                                                            </a>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                    @elseif(strpos($p->transaction_string, 'rejected') !== false)
                                            <button type="button" class="btn btn-sm btn-flat btn-warning " data-toggle="modal" data-target="#modal{{$p->id}}">
                                                <i class="fa fa-gears" style=" vertical-align: middle;" aria-hidden="true"></i>&nbsp;Add Payment
                                            </button>
                                            <div class="modal fade" id="modal{{$p->id}}">
                                                <div class="modal-dialog ">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">×</span></button>
                                                            <h4 class="modal-title">Payment #{{$p->id}} for Booking #{{$p->booking->id}}
                                                                @if($p->booking->getReferralBySon()!=null)
                                                                    <small style="color: darkred;">has referral: #
                                                                        <a href="{{ route('bookings.info',[$p->booking->getParentBooking()->id]) }}">
                                                                            {{$p->booking->getParentBooking()->code}}
                                                                        </a>
                                                                    </small>
                                                                @endif
                                                            </h4>
                                                            <h3>
                                                                Organizer: {{$p->booking->org_name}}
                                                            </h3>
                                                        </div>
                                                        <form method="post" action="{{ route('bookings.info.payments.mercadopago', [$p->booking->id,$p->id]) }}">
                                                        <div class="modal-body">
                                                            {{ csrf_field() }}
                                                            <input type="text" class="form-control custom-date" placeholder="Date" name="date" id="date">
                                                            <input type="text" class="form-control" placeholder="Reference" name="reference" id="reference">
                                                            <input type="text" class="form-control" placeholder="Description" name="description" id="description">
                                                            <input type="text" class="form-control" placeholder="Method" name="method" id="method">
                                                            <input type="text" class="form-control" placeholder="Amount" name="amount" id="amount">
                                                            <select class="form-control" name="currency">
                                                                <option value="MXN">MXN</option>
                                                            </select>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="col-xs-4 btn btn-success pull-right" style="margin: 0">
                                                                <i class="fa fa-check" style=" vertical-align: middle;" aria-hidden="true"></i>
                                                                Add Payment
                                                            </button>
                                                        </div>
                                                        </form>
                                                    </div>

                                                </div>
                                            </div>
                                    @else
                                        <a href="{{route('payments.conciliate.verify',[$p->id])}}" type="button" class="btn btn-sm btn-flat btn-success"
                                            onclick="return confirm('Review Payment in MERCADO PAGO!');">
                                            <i class="fa fa-check" style=" vertical-align: middle;" aria-hidden="true"></i>&nbsp;Conciliate
                                        </a>
                                    @endif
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

    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
    <link href="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.js') }}"></script>
    <script>
        $('.custom-date').datepicker();

        $(document).ready(function() {
            $('#table-all').DataTable({
                "pageLength": 50,
                "order": [[ 1, "desc" ]]
            });
        } );
    </script>
@endsection
