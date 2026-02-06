
@extends('layouts.admin')

@section('title', 'Multimedia Packages')

@section('subtitle', 'All Multimedia Packages Data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('multimedia.create') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;Add New Package</a>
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
                            <td>Description</td>
                            <td>Name</td>
                            <td>Price</td>
                            <td>Actions</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Description</td>
                            <td>Name</td>
                            <td>Price</td>
                            <td>Actions</td>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($mul as $m)
                            <tr>
                                <td>{{ $m->name }}</td>
                                <td>{{ $m->description }}</td>
                                <td>{{ $m->price }}</td>
                                <td>
                                    <div class="btn-group-sm">
                                        <a href="{{ route('multimedia.edit',['multimedia'=>$m->id]) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form style="display: inline;" method="post" action="{{ route('multimedia.destroy',[ 'multimedia' => $m->id]) }}">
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