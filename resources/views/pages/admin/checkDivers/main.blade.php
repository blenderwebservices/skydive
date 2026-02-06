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
                        Divers Balance
                    </h3>
                </div>
                <div class="box-body">
                    <table id="table-all" class="display compact" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <th>Data</th>
                            <th>Options</th>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <th>Data</th>
                            <th>Options</th>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($bookings as $b)
                            <tr>
                                <td>
                                    @if($b->org_name)
                                        {{ $b->code }} <br>
                                        {{ $b->org_name }} <br>
                                        {{ $b->org_phone }} <br>
                                        {{ $b->org_email }} <br>
                                        {{$b->budget}}
                                        @If($b->customers_jumped==true)
                                            <br><span class="label label-warning" >JUMPED</span>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('check.diver.check', [ $b->code ]) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-info-circle"></i>
                                        More Info
                                    </a>
                                    @If($b->customers_jumped!==true)
                                        <a href="{{ route('check.diver.email.resend', [$b->code]) }}" class="btn btn-warning btn-sm" onclick="return confirm('Are you sure?');">
                                            Re-Send Mail
                                        </a>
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
