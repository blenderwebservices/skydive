<?php use Collective\Html\FormFacade; ?>

@extends('layouts.admin')

@section('title', 'Divers')

@section('subtitle', 'Diver Balance')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3>
                        <strong>{{ $b->code }}</strong> | {{ $b->org_name }} Balance
                    </h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-xs-12">
                            <h4>Tickets Available</h4>
                            <div class="row">
                                <div class="col-xs-12">
                                    <table class="table table-bordered table-responsive" >
                                        <tr>
                                            <th>Date</th>
                                            <th>Reference</th>
                                        </tr>
                                        @if($b->getPayments()==null)
                                            <tr>
                                                <td colspan="4" class="warning text-center">
                                                    * There is not invites *
                                                </td>
                                            </tr>
                                        @else
                                            @foreach($b->getPaymentsInvite() as $p)
                                                <tr  style="font-size: .8em">
                                                    <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d-M-Y')}}</td>
                                                    <td>{{ $p->transaction_string }}</td>
                                                </tr>
                                            @endforeach

                                            <tr>
                                                <th style="text-align: center">Available Tickets</th>
                                                @if($b->budget=='STAFF' OR $b->budget=='DIVER')
                                                    <td>
                                                        {{ ($b->getPaymentsInvite()->count() >1) ? $b->getPaymentsInvite()->count().' TICKETS' : $b->getPaymentsInvite()->count().' TICKET' }} </td>
                                                @endif
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12">
                            <table class="table table-responsive">
                                <form method="post" action="{{ route('check.diver.add', [$b->code]) }}">
                                    {{ csrf_field() }}
                                    <tr>
                                        <td><input type="text" class="form-control" placeholder="Date" name="date" id="date2"></td>
                                        <td><input type="text" class="form-control" placeholder="Reference" name="reference" id="reference"></td>
                                        <td>{{ Form::submit('Add', array('class' => 'btn btn-sm btn-primary btn-block btn-flat')) }}</td>
                                    </tr>
                                </form>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xs-12">
                            <h4>Redeemed Tickets</h4>
                            <table class="table table-responsive" >
                                <tr>
                                    <th>Date</th>
                                    <th>Reference</th>
                                    <th>Description</th>
                                </tr>
                                @if($b->getPayments()==null)
                                    <tr>
                                        <td colspan="4" class="warning text-center">
                                            * NO INVITES *
                                        </td>
                                    </tr>
                                @else
                                    @foreach($b->getPaymentsInviteRedemtion() as $p)
                                        <tr  style="font-size: .8em">
                                            <td>{{ \Carbon\Carbon::parse($p->updated_at)->format('d-M-Y')}}</td>
                                            <td>{{ $p->transaction_string }}</td>
                                            <td>{{ $p->concept }}</td>
                                        </tr>
                                    @endforeach

                                    <form method="post" class="form-control" action="{{ route('check.diver.remove', [$b->code]) }}">
                                        {{ csrf_field() }}
                                        <tr>
                                            <td colspan="2">
                                                <select name="invite" class="form-control">
                                                    @foreach($b->getPaymentsInvite() as $p)
                                                    <option value="{{ $p->id }}">{{ \Carbon\Carbon::parse($p->created_at)->format('d-M-y')}} | {{ $p->transaction_string }} | {{ $p->concept }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>{{ Form::submit('Redeem', array('class' => 'btn btn-sm btn-warning btn-block btn-flat')) }}</td>
                                        </tr>
                                    </form>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('page-scripts')

    <link href="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.js') }}"></script>

    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
    <script>
        $('#date').datepicker();
        $('#date2').datepicker();

        $(document).ready(function() {
            $('#table-all').DataTable( {
                "order": [[1,"asc"]],
                "ordering": true,
                "search": true,
                "show": false,
                "info": false,
                "scrollY": '50vh',
                "scrollCollapse": true,
                "paging": false
            } );
        } );
    </script>
@endsection