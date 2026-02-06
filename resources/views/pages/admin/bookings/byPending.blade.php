

@extends('layouts.admin')

@section('title', ' 2ND JUMP Bookings')

@section('subtitle', 'All 2ND JUMP Bookings')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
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
                                    {{ $b->jump_date }}<br/>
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
                                    @if($b->org_name)
                                        {{ $b->org_name }}
                                    @endif
                                    @if($b->org_email)
                                        <br>{{ $b->org_email }}
                                    @endif
                                    @if($b->org_phone)
                                        <br>{{ $b->org_phone }}
                                    @endif
                                    @if($b->is_pending==true)
                                        <br><span class="label label-warning" >PENDING</span>
                                    @endif
                                    @If($b->customers_jumped==true)
                                        <br><span class="label label-success" >JUMPED</span>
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
                                <td>
                                    {{ $b->budget.' / '.$b->created_at }}
                                </td>
                                <td>
                                    <div class="btn-group-sm">
                                        <a href="{{ route('bookings.info',['bookings'=>$b->id]) }}" class="btn btn-sm btn-info">
                                            <i class="fa fa-info-circle"></i>
                                        </a>
                                        <form style="display: inline;" method="get" action="{{ route('bookings.destroy',[ 'bookings' => $b->id]) }}">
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