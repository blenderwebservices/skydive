

@extends('layouts.admin')

@section('title', 'My Bookings')

@section('subtitle', 'Bookgins for '.\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->email)

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    <table id="table-all" class="display compact" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <td>Code</td>
                            <td>Date&Hour</td>
                            <td>Type</td>
                            <td>People</td>
                            <td>Status</td>
                            <td>Created At</td>
                            @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->inRole('partners') and !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->inRole('agencies'))
                                <td>Actions</td>
                            @endif
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Code</td>
                            <td>Date&Hour</td>
                            <td>Type</td>
                            <td>People</td>
                            <td>Status</td>
                            <td>Created At</td>
                            @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->inRole('partners') and !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->inRole('agencies'))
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
                                    <!-- $b->getJump()->description  -->
                                </td>
                                <td>
                                    <b>{{ $b->customers->count() }} People</b><br>
                                    @if($b->getLeader()!=null)
                                        {{ $b->getLeader()->first_name.' '.$b->getLeader()->last_name}}<br>
                                    @else
                                        <?php
                                        foreach($b->customers as $cus){
                                            echo ''.$cus->first_name.' '.$cus->last_name;
                                        }
                                        ?>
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
                                    @else
                                        <br>
                                        <b>{{ $b->budget }}</b>
                                    @endif
                                </td>
                                <td>
                                    @if(!\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->inRole('partners') and !\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->inRole('agencies'))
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
            $('#table-all').DataTable();
        } );
    </script>
@endsection