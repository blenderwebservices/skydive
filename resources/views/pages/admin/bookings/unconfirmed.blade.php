

@extends('layouts.admin')

@section('title', 'Global Unconfirmed Bookings')

@section('subtitle', '')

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
                            <td>Dz</td>
                            <td>Type</td>
                            <td>People</td>
                            <td>Created At</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Code</td>
                            <td>Date&Hour</td>
                            <td>Dz</td>
                            <td>Type</td>
                            <td>People</td>
                            <td>Created At</td>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($bookings as $b)
                            <tr>
                                <td>
                                    @If($b->customers_jumped==true)
                                        <br><span class="label label-warning" >JUMPED</span>
                                    @endif
                                    <a href="{{ route('bookings.info', [$b->id]) }}">{{ $b->code }}</a>
                                </td>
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
                                    @if($b->org_name!=null)
                                        {{ $b->org_name }} <br>
                                        {{ $b->org_phone }} <br>
                                        {{ $b->org_email }}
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
                "pageLength": 50
            });
        } );
    </script>
@endsection
