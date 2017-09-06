

@extends('layouts.admin')

@section('title', $dz->name.' Bookings')

@section('subtitle', 'Date: '.$date)

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;New Booking</a>
                        <a href="{{ route('admin.bookings.view.date.generate.files',[$dz->id,$date]) }}" class="btn btn-success"><i class="fa fa-download"></i>&nbsp;Generate Dz Files</a>
                        <a href="{{ route('admin.bookings.view.date.generate.csv',[$dz->id,$date]) }}" class="btn btn-info"><i class="fa fa-file-archive-o"></i>&nbsp;Generate CSV File</a>
                        <a href="{{ route('admin.bookings.mail.reminder',[$dz->id,$date]) }}" class="btn btn-warning"><i class="fa fa-mail-forward"></i>&nbsp;Send Email Payment Reminder</a>
                        <a href="{{ route('admin.bookings.sms.reminder',[$dz->id,$date]) }}" class="btn btn-danger"><i class="fa fa-mobile"></i>&nbsp;Send SMS Payment Reminder</a>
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
                                    @if($b->pending==true)
                                        <br><span class="label label-warning" >PENDING</span>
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
                                    <div class="btn-group-sm">
                                        <a href="{{ route('admin.bookings.info',['bookings'=>$b->id]) }}" class="btn btn-sm btn-info">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <form style="display: inline;" method="post" action="{{ route('admin.bookings.destroy',[ 'bookings' => $b->id]) }}">
                                            {{ method_field('DELETE') }}
                                            {{ csrf_field() }}
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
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
            $('#table-all').DataTable();
        } );
    </script>
@endsection