

@extends('layouts.admin')

@section('title', 'Roles')

@section('subtitle', 'All roles data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('roles.create') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;Add Role</a>
                        <a href="{{ route('roles.printList') }}" class="btn btn-primary"><i class="fa fa-print"></i>&nbsp;Print List</a>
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
                                <td>Name</td>
                                <td>Slug</td>
                                <td>Permissions</td>
                                <td>Actions</td>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <td>Name</td>
                                <td>Slug</td>
                                <td>Permissions</td>
                                <td>Actions</td>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach($roles as $r)
                                <tr>
                                    <td>{{ $r->name }}</td>
                                    <td>{{ $r->slug }}</td>
                                    <td >
                                        <div class="btn-group-sm">
                                            <a class="label label-success add-permission" href="{{ route('roles.addPermission',['roles'=>$r->id]) }}"><i class="fa fa-plus-circle"></i></a>
                                            <a class="label label-danger sub-permission" href="{{ route('roles.subPermission',array('roles'=>$r->id)) }}"><i class="fa fa-minus-circle"></i></a>
                                        </div>
                                        <div style="max-height: 100px; overflow: hidden;">
                                            @foreach(array_keys($r->permissions) as $key)
                                                {{ $key }}<br>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group-sm">
                                            <a href="{{ route('roles.edit',['roles'=>$r->id]) }}" class="btn btn-sm btn-warning">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <form style="display: inline;" method="post" action="{{ route('roles.destroy',[ 'roles' => $r->id]) }}">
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