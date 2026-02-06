

@extends('layouts.admin')

@section('title', 'My Bookings')

@section('subtitle', 'Bookgins for '.\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->email)

@section('content')
    <div class="row">

    </div>
    <div class="row">
        <div class="col-xs-12 col-sm-3">
            <div class="info-box">
                <span class="info-box-icon bg-aqua"><i class="ion ion-ios-gear-outline"></i>
                    {{ $bookings->count() }}
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Second Jumps </span> <span class="text-muted">For the period</span>
                </div>
                <!-- /.info-box-content -->
            </div>
        </div>
        <div class="col-xs-6 col-sm-6">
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
        <div class="col-xs-12 col-sm-3">
            <div class="box text-center">
                <div class="box-body">
                    <a href="{{ route('bookings.create.pending') }}" class="btn btn-flat btn-sm btn-success">Register 2ND JUMP</a>
                    <a href="{{ route('secondjump.get.form') }}" class="btn btn-flat btn-sm btn-info">Download List</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div style="overflow:auto;" class="box-body">
                    <table id="table-all" class="display compact" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <td>Code</td>
                            <td>Date&Hour</td>
                            <td>Dz</td>
                            <td>Type</td>
                            <td>People</td>
                            <td>Status</td>
                            <td>Created At</td>
                            @if( !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('agencies'))
                                <td>Actions</td>
                            @endif
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Code</td>
                            <td>Date&Hour</td>
                            <td>Dz</td>
                            <td>Type</td>
                            <td>People</td>
                            <td>Status</td>
                            <td>Created At</td>
                            @if( !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('agencies'))
                              <td>Actions</td>
                            @endif
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($bookings as $b)
                            <tr>
                                <td>{{ $b->code }}</td>
                                <td>
                                    {{ $b->jump_date->format('Y-m-d') }}<br/>
                                    {{ $b->jump_time }}
                                </td>
                                <td>
                                    @if($b->dropzone->id == 1)
                                        CUA
                                        <i class="fa fa-circle-o text-aqua"></i>
                                    @elseif($b->dropzone->id == 2)
                                        PUE
                                        <i class="fa fa-circle-o text-red"></i>
                                    @elseif($b->dropzone->id == 3)
                                        PTO
                                        <i class="fa fa-circle-o text-yellow"></i>
                                    @endif
                                </td>
                                <td>
                                    {{ $b->getJump()->description }}
                                </td>
                                <td>
                                    <b>{{ $b->customers->count() }} People</b><br>
                                    @if($b->getLeader()!=null)
                                        {{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name}}<br>
                                    @else
                                        <?php
                                        foreach ($b->customers as $cus) {
                                            echo ''.$cus->first_name.' '.$cus->last_name;
                                        }
                                        ?>
                                    @endif
                                </td>
                                <td>
                                    @if($b->is_pending == true)
                                        <span class="label label-warning">Pending</span>
                                    @else
                                        <span class="label label-success">Booked</span>
                                    @endif
                                    @If($b->customers_jumped==true)
                                        <br><span class="label label-success" >JUMPED</span>
                                    @endif
                                </td>
                                <td>{{ with($b->created_at)->format('Y-m-d') }}
                                    @if($b->seller!=null)
                                        <br> by
                                        <b>{{ $b->seller->email }}</b>
                                    @else
                                        <br>
                                        <b>{{ $b->budget }}</b>
                                    @endif
                                </td>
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

    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.0/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.0/jquery-ui.js"></script>
    <link href="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#table-all').DataTable({
                "pageLength": 50,
                "order": [[ 6, "desc" ]]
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
                window.location.href = '/admin/pending/date/' + from.toISOString().slice(0, 10) + '/' + to.toISOString().slice(0, 10)
            }
        });

    </script>
@endsection
