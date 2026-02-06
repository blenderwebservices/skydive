
@extends('layouts.admin')

@section('title', 'Schedules')

@section('subtitle', 'All Schedule Data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('exceptions.create') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;Add New Exception</a>
                        <a href="{{ route('setException.get') }}" class="btn btn-success"><i class="fa fa-check"></i>&nbsp;Set Exceptions</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    <table id="table-all" class="table table-striped table-bordered" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <td>Date</td>
                            <td>Hour</td>
                            <td>Capacity</td>
                            <td>Status</td>
                            <td>Actions</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Date</td>
                            <td>Hour</td>
                            <td>Capacity</td>
                            <td>Status</td>
                            <td>Actions</td>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($schedules as $s)
                            <tr>
                                <td>{{ $s->date }}</td>
                                <td>{{ $s->hour }}</td>
                                <td>{{ $s->capacity }}</td>
                                <td>
                                    @if($s->is_enabled)
                                        <span class="label label-success">Enabled</span>
                                    @else
                                        <span class="label label-warning">Disabled</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group-sm">
                                        <a href="{{ route('exceptions.edit',['exceptions'=>$s->id]) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form style="display: inline;" method="post" action="{{ route('exceptions.destroy',[ 'exceptions' => $s->id]) }}">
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