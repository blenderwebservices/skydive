

@extends('layouts.admin')

@section('title', 'My Bookings')

@section('subtitle', 'Bookgins for '.\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->email)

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
                    <p id="warning-text" style="color: darkred;" class="text-muted"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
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
                            @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('partners') AND !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('agency'))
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
                            @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('partners') AND !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('agency'))
                                <td>Actions</td>
                            @endif
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($bookings as $b)
                            <tr>
                                <td>{{ $b->code }}</td>
                                <td>
                                    {{ $b->jump_date->format('l d-m-Y') }}<br/>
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
                                    {{ $b->org_name }} <br>
                                    {{ $b->org_phone }} <br>
                                    {{ $b->org_email }}
                                </td>
                                <td>
                                    @if($b->is_confirmed==3)
                                        <span class="label label-success" style="background-color: darkgreen !important;">Confirmed</span>
                                    @elseif($b->is_confirmed==2)
                                        <span class="label label-success" style="background-color: yellowgreen !important;">Confirmed</span>
                                    @elseif($b->is_confirmed==1)
                                        <span class="label label-warning">Confirmed</span>
                                    @else
                                        <span class="label label-danger">Unconfirmed</span>
                                    @endif
                                    @If($b->customers_jumped==true)
                                        <br><span class="label label-warning" >JUMPED</span>
                                    @endif
                                </td>
                                <td>{{ with($b->created_at)->format('d M Y') }}
                                </td>
                                @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('partners') AND !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('agency'))
                                <td>
                                    <div class="btn-group-sm">
                                        <a href="{{ route('bookings.info',[ 'bookings' => $b->id]) }}" class="btn btn-sm btn-info">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('partners') AND !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::inRole('agency'))
                                            <form style="display: inline;" method="get" action="{{ route('bookings.destroy',[ 'bookings' => $b->id]) }}">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                                @endif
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
            $('#table-all').DataTable();
        } );

        $("#from").datepicker({
            dateFormat: 'yy-mm-dd',
            format: 'YYYY-mm-dd',
            onSelect: function(){
                goToDate()
            }
        });

        $("#to").datepicker({
            dateFormat: 'yy-mm-dd',
            format: 'YYYY-mm-dd',
            onSelect: function(){
                goToDate()
            }
        });

        function goToDate() {
            var from = new Date(document.getElementById('from').value)
            var to = new Date(document.getElementById('to').value)
            if (to < from ) {
                $("#warning-text").html('The date range is Incorrect...');
                return;
            } else {
                $("#warning-text").html('');
            }
            console.log('From: ' + from + ' / To:' + to)
            window.location.href = '/admin/mybookings/' + from.toISOString().slice(0, 10) + '/' + to.toISOString().slice(0, 10)
        }
    </script>
@endsection
