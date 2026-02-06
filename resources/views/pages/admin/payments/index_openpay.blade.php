

@extends('layouts.admin')

@section('title', 'Mercado Pago Payments')

@section('subtitle', 'All Bookings data')

@section('content')
    <div class="row">
        <div class="col-xs-12 col-md-6 col-md-offset-3">
            <div class="box text-center">
                <div class="box-body">
                    <label for="from">
                        From:
                        <input type="text" id="from" class="form-control" value="{{ $from }}">
                    </label>
                    <label for="to">
                        To:
                        <input type="text" id="to" class="form-control" value="{{ $to }}">
                    </label>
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
                                <td>Dz</td>
                                <td>Booking Code</td>
                                <td>Date & Time</td>
                                <td>Parent</td>
                                <td>Type</td>
                                <td>Description</td>
                                <td>Amount</td>
                                <td>Conciliated</td>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td>Dz</td>
                                <td>Booking Code</td>
                                <td>Date & Time</td>
                                <td>Parent</td>
                                <td>Type</td>
                                <td>Description</td>
                                <td>Amount</td>
                                <td>Conciliated</td>
                            </tr>
                        </tfoot>
                        <tbody>
                        @foreach($payments as $p)
                        <tr>
                            <td>
                                @if($p->booking->dropzone->id == 1)
                                    CUA
                                    <i class="fa fa-circle-o text-aqua"></i>
                                @elseif($p->booking->dropzone->id == 2)
                                    PUE
                                    <i class="fa fa-circle-o text-red"></i>
                                @elseif($p->booking->dropzone->id == 3)
                                    PTO
                                    <i class="fa fa-circle-o text-yellow"></i>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('bookings.info',[$p->booking_id]) }}">
                                    {{ $p->booking->code }}
                                </a>
                                - {{ $p->booking->org_name }}
                            </td>
                            <td>{{ $p->created_at->format('Y-m-d H:i:s') }}</td>
                            <td>
                                @if($p->booking->getReferralBySon()!=null)
                                    <a href="{{ route('bookings.info',[$p->booking->getParentBooking()->id]) }}">
                                        {{ $p->booking->getParentBooking()->code }}
                                    </a>
                                    - {{ $p->booking->getParentBooking()->org_name }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $p->openpay_trans_id }}</td>
                            <td>{{ $p->concept }}</td>
                            <td>$ {{ number_format($p->amount, 2, '.', ',')}} {{ $p->currency }}</td>
                            <td>
                                @if($p->is_conciliated!=true)
                                @else
                                    by {{ $p->conciliatedBy()->email }}
                                @endif

                                @if($p->is_conciliated!=true)
                                    @if($p->transaction_string==='completed')
                                        <a href="{{route('payments.conciliate.verify',[$p->id])}}" type="button" class="btn btn-sm btn-flat btn-success"
                                            onclick="return confirm('Review Payment in OPEN PAY!');">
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
    <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
    <link href="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.js') }}"></script>
    <script>
        $('.custom-date').datepicker();

        $(document).ready(function() {
            $('#table-all').DataTable({
                "pageLength": 50,
                "order": [[ 2, "desc" ]]
            });
        } );

        $("#from").datepicker({
            dateFormat: 'yy-mm-dd',
            format: 'YYYY-mm-dd',
            onSelect: function(){
            }
        });

        $("#to").datepicker({
            dateFormat: 'yy-mm-dd',
            format: 'YYYY-mm-dd',
            onSelect: function(){
                var from = new Date(document.getElementById('from').value)
                var to = new Date($(this).datepicker('getDate'))
                console.log('From: ' + from + ' / To:' + to)
                window.location.href = '/admin/payments/date/openpay/' + from.toISOString().slice(0, 10) + '/' + to.toISOString().slice(0, 10)
            }
        });
    </script>
@endsection
