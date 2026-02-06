
@extends('layouts.admin')

@section('title', 'System Logs')

@section('subtitle', 'All System Activity')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box box-danger">
                <div class="box-body">
                    <table id="table-all" class="table table-striped table-bordered" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <td>User</td>
                            <td>Action</td>
                            <td>Datetime</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>User</td>
                            <td>Action</td>
                            <td>Datetime</td>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td>{{ '('.$log->user->id.') '.$log->user->email }}</td>
                                <td>{{ $log->action }}</td>
                                <td>{{ $log->created_at->format('\a\t h:i:s a, d M Y ') }}</td>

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