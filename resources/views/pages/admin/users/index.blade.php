@extends('layouts.admin')

@section('title', 'Users')

@section('subtitle', 'All user data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;Add User</a>
                        <a href="{{ route('users.email.form') }}" class="btn btn-primary"><i class="fa fa-mail"></i>&nbsp;Email Notice To Users</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    <h3>Users</h3>
                    <table id="table-all" class="table table-striped table-bordered" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach( $users as $u)
                            <tr>
                                <td>{{ $u->first_name }} {{ $u->last_name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    <div class="btn-group-sm">
                                        <a class="label label-success " href="{{ route('users.roleAdd',['users'=>$u->id]) }}"><i class="fa fa-plus-circle"></i></a>
                                        <a class="label label-danger " href="{{ route('users.roleSub',array('users'=>$u->id)) }}"><i class="fa fa-minus-circle"></i></a>
                                    </div>
                                    @foreach($u->getRoles() as $r)
                                        {{ $r->slug.' - '.$r->name }}
                                    @endforeach
                                </td>
                                <td>
                                    @if(\Cartalyst\Sentinel\Laravel\Facades\Activation::completed(\Cartalyst\Sentinel\Laravel\Facades\Sentinel::findById($u->id)))
                                        <span class="label label-success">Active</span>
                                        <form style="display: inline;" method="post" action="{{ route('users.deactivateDo') }}">
                                            {{ csrf_field() }}
                                            <input class="hide" type="text" value="{{ $u->id }}" name="user_id">
                                            <button type="submit" class="btn btn-polygon btn-sm btn-warning">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="label label-warning">Inactive</span>
                                        <form style="display: inline;" method="post" action="{{ route('users.activateDo') }}">
                                            {{ csrf_field() }}
                                            <input class="hide" type="text" value="{{ $u->id }}" name="user_id">
                                            <button type="submit" class="btn btn-sm  btn-flat btn-success">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                </td>
                                <td>
                                    <div class="btn-group-sm">
                                        <button id="{{ $u->id }}" class="btn btn-sm btn-info btn-user-info" data-toggle="modal" data-target="#modal-user-info">
                                            <i class="fa fa-info-circle"></i>
                                        </button>
                                        <a href="{{ route('users.edit',['users'=>$u->id]) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form style="display: inline;" method="post" action="{{ route('users.destroy',[ 'users' => $u->id]) }}">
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

    <!-- INFO USER MODAL -->
    <div class="modal modal-info fade" tabindex="-1" role="dialog" id="modal-user-info">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">User Data</h4>
                </div>
                <div class="modal-body" id="modal-user-info-text">
                    <p></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" id="btn-user-info-dismiss" data-dismiss="modal">Close</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <link href="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#table-all').DataTable();
        } );

        $('.btn-user-info').click(function () {
            $.get(
                    '/admin/users/'+$(this).attr('id'),
                    function (data) {
                        $('#modal-user-info-text').empty();

                        var text = '';
                        text += 'Id: '+data.id+'<br>';
                        text += 'First Name: '+data.first_name+'<br>';
                        text += 'Last Name: '+data.last_name+'<br>';
                        text += 'Email: '+data.email+'<br>';
                        text += 'Last Login: '+data.last_login+'<br>';
                        text += 'Permissions: '+data.permissions+'<br>';
                        $('#modal-user-info-text').html(text);

                    }
            );
        });
        $('#btn-user-info-dismiss').click(function () {
            $('#modal-user-info-text');
        });

    </script>
@endsection@extends('layouts.admin')

@section('title', 'Users')

@section('subtitle', 'All user data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;Add User</a>
                        <a href="{{ route('users.printList') }}" class="btn btn-primary"><i class="fa fa-print"></i>&nbsp;Print List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    <h3>Users</h3>
                    <table id="table-all" class="table table-striped table-bordered" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach( $users as $u)
                            <tr>
                                <td>{{ $u->first_name }} {{ $u->last_name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    <div class="btn-group-sm">
                                        <a class="label label-success " href="{{ route('users.roleAdd',['users'=>$u->id]) }}"><i class="fa fa-plus-circle"></i></a>
                                        <a class="label label-danger " href="{{ route('users.roleSub',array('users'=>$u->id)) }}"><i class="fa fa-minus-circle"></i></a>
                                    </div>
                                    @foreach($u->getRoles() as $r)
                                        {{ $r->slug.' - '.$r->name }}
                                    @endforeach
                                </td>
                                <td>
                                    @if(\Cartalyst\Sentinel\Laravel\Facades\Activation::completed(\Cartalyst\Sentinel\Laravel\Facades\Sentinel::findById($u->id)))
                                        <span class="label label-success">Active</span>
                                        <form style="display: inline;" method="post" action="{{ route('users.deactivateDo') }}">
                                            {{ csrf_field() }}
                                            <input class="hide" type="text" value="{{ $u->id }}" name="user_id">
                                            <button type="submit" class="btn btn-polygon btn-sm btn-warning">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="label label-warning">Inactive</span>
                                        <form style="display: inline;" method="post" action="{{ route('users.activateDo') }}">
                                            {{ csrf_field() }}
                                            <input class="hide" type="text" value="{{ $u->id }}" name="user_id">
                                            <button type="submit" class="btn btn-sm  btn-flat btn-success">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                </td>
                                <td>
                                    <div class="btn-group-sm">
                                        <button id="{{ $u->id }}" class="btn btn-sm btn-info btn-user-info" data-toggle="modal" data-target="#modal-user-info">
                                            <i class="fa fa-info-circle"></i>
                                        </button>
                                        <a href="{{ route('users.edit',['users'=>$u->id]) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form style="display: inline;" method="post" action="{{ route('users.destroy',[ 'users' => $u->id]) }}">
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

            <!-- INFO USER MODAL -->
    <div class="modal modal-info fade" tabindex="-1" role="dialog" id="modal-user-info">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">User Data</h4>
                </div>
                <div class="modal-body" id="modal-user-info-text">
                    <p></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" id="btn-user-info-dismiss" data-dismiss="modal">Close</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <link href="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.css') }}" rel="stylesheet" type="text/css">
    <script src="{{ asset('bower_components/AdminLTE/plugins/datatables/jquery.dataTables.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#table-all').DataTable();
        } );

        $('.btn-user-info').click(function () {
            $.get(
                    '/admin/users/'+$(this).attr('id'),
                    function (data) {
                        $('#modal-user-info-text').empty();

                        var text = '';
                        text += 'Id: '+data.id+'<br>';
                        text += 'First Name: '+data.first_name+'<br>';
                        text += 'Last Name: '+data.last_name+'<br>';
                        text += 'Email: '+data.email+'<br>';
                        text += 'Last Login: '+data.last_login+'<br>';
                        text += 'Permissions: '+data.permissions+'<br>';
                        $('#modal-user-info-text').html(text);

                    }
            );
        });
        $('#btn-user-info-dismiss').click(function () {
            $('#modal-user-info-text');
        });

    </script>
@endsection