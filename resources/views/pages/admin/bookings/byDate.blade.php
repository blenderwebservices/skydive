

@extends('layouts.admin')

@section('title', $dz->name.' Bookings')

@section('subtitle', 'Date: '.$date)

@section('content')
    @if($bookings->count()>0)
        <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('bookings.view.date.generate.files',[$dz->id,$date]) }}" class="btn btn-success"><i class="fa fa-download"></i>&nbsp;Generate Dz Files</a>
                        <a href="{{ route('bookings.view.date.generate.csv',[$dz->id,$date]) }}" class="btn btn-info"><i class="fa fa-file-archive-o"></i>&nbsp;Generate CSV File</a>
                        <a href="{{ route('openpay.receipts.view',[$dz->id,$date]) }}" target="_blank" class="btn btn-danger"><i class="fa fa-money"></i> OpenPay Receipts</a>
                        @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->inRole('staff-file-access'))
                            <a href="{{ route('bookings.mail.reminder',[$dz->id,$date]) }}" class="btn btn-warning"><i class="fa fa-mail-forward"></i>&nbsp;Send Email Payment Reminder</a>
                        @endif
                    </div>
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
                            <td>People</td>
                            <td>Status</td>
                            <td>Created At</td>
                            <td>Actions</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Code</td>
                            <td>Date&Hour</td>
                            <td>Dz</td>
                            <td>People</td>
                            <td>Status</td>
                            <td>Created At</td>
                            <td>Actions</td>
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
                                    @if($b->dropzone_id == 1)
                                        <i class="fa fa-circle-o text-aqua"></i>
                                    @elseif($b->dropzone_id == 2)
                                        <i class="fa fa-circle-o text-red"></i>
                                    @elseif($b->dropzone_id == 3)
                                        <i class="fa fa-circle-o text-yellow"></i>
                                    @endif
                                </td>
                                <td>
                                    <b>{{ $b->customers->count() }} People</b><br>
                                    @if($b->org_name)
                                        {{ $b->org_name }}
                                    @endif
                                    @if($b->org_email)
                                        <br>{{ $b->org_email }}
                                    @endif
                                    @if($b->org_phone)
                                        <br>{{ $b->org_phone }}
                                    @endif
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
                                    @if($b->is_pending==true)
                                        <br><span class="label label-warning" >SS Pending</span>
                                    @endif
                                    @If($b->customers_jumped==true)
                                        <br><span class="label label-success" >JUMPED</span>
                                    @endif
                                </td>
                                <td>{{ with($b->created_at)->format('d M Y') }}
                                    @if($b->seller!=null)
                                        <br> by
                                        <b>{{ $b->seller->email }}</b>
                                    @endif
                                    @if($b->budget=='ONLINE')
                                        <br>
                                        <b>Online Form</b>
                                    @endif
                                </td>
                                <td>
                                    @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->inRole('staff-file-access'))
                                        <div class="btn-group-sm">
                                            <a href="{{ route('bookings.info',['bookings'=>$b->id]) }}" class="btn btn-sm btn-info">
                                                <i class="fa fa-info-circle"></i>
                                            </a>

                                            @if($b->canBeModified())
                                                <form style="display: inline;" method="post" action="{{ route('bookings.destroy',[ 'bookings' => $b->id]) }}">
                                                    {{ method_field('DELETE') }}
                                                    {{ csrf_field() }}
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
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
    @else
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-body">
                        <h1>Nothing to show</h1>
                    </div>
                </div>
            </div>
        </div>
    @endif



@endsection

@section('page-scripts')

    <link href="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#table-all').DataTable();
        } );
    </script>
@endsection