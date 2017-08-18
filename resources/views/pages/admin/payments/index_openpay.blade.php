

@extends('layouts.admin')

@section('title', 'Mercado Pago Payments')

@section('subtitle', 'All Bookings data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    @if($verified==null)
                        <a href="{{ route('admin.payments.openpay',[1]) }}" class="btn btn-flat btn-sm btn-success">Show Conciliated</a>
                    @else
                        <a href="{{ route('admin.payments.openpay') }}" class="btn btn-flat btn-sm btn-warning">Hide Conciliated</a>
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
                                <td>Status</td>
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
                                <td>Status</td>
                                <td>Amount</td>
                                <td>Conciliated</td>
                            </tr>
                        </tfoot>
                        <tbody>
                        @foreach($payments as $p)
                        <tr>
                            <td>
                                <a href="{{ route('admin.bookings.info',[$p->booking_id]) }}">
                                    {{ $p->booking->code }}
                                </a>
                            </td>
                            <td>{{ $p->created_at->format('Y-m-d H:i:s') }}</td>
                            <td>
                                @if($p->booking->getReferralBySon()!=null)
                                    <a href="{{ route('admin.bookings.info',[$p->booking->getParentBooking()->id]) }}">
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
                                    @if($p->transaction_string==='completed')
                                        <a href="{{route('admin.payments.conciliate.verify',[$p->id])}}" type="button" class="btn btn-sm btn-flat btn-success"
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
