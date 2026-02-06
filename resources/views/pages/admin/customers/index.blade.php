
@extends('layouts.admin')

@section('title', 'Customers')

@section('subtitle', 'All Customer List and Data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-body">
                    <table id="table-all" class="table table-striped table-bordered" cellspacing="0" width="100%" >
                        <thead>
                        <tr>
                            <td>Id</td>
                            <td>Full Name</td>
                            <td>Email</td>
                            <td>Phone(s)</td>
                            <td>Bookings</td>
                            <td>Has User</td>
                            <td>Actions</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Id</td>
                            <td>Full Name</td>
                            <td>Email</td>
                            <td>Phone(s)</td>
                            <td>Bookings</td>
                            <td>Has User</td>
                            <td>Actions</td>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($cus as $c)
                            <tr>
                                <td>{{ $c->id }}</td>
                                <td>{{ $c->first_name.' '.$c->last_name }}</td>
                                <td>{{ $c->email }}</td>
                                <td>
                                    {{ 'H: '.$c->phone }}<br>
                                    {{ 'W: '.$c->phone_work }}<br>
                                    {{ 'M: '.$c->phone_mobile }}
                                </td>
                                <td>
                                    @if($c->bookings->count())
                                        <b>{{ $c->bookings->count() }} Bookings</b><br>
                                        @foreach($c->bookings as $b)
                                            <a href="{{ route('bookings.show',$b->id) }}" style="text-decoration: none;">ID #{{ $b->id }}</a>
                                        @endforeach
                                    @else
                                        No Bookings
                                    @endif
                                </td>
                                <td>
                                    @if($c->user != null)
                                        <a href="{{ route('users.index') }}" style="text-decoration: none;">ID #{{ $c->user->id }}</a>
                                    @else
                                        No User
                                    @endif

                                </td>
                                <td>
                                    <div class="btn-group-sm">
                                        <a href="{{ route('customers.edit',['customers'=>$c->id]) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form style="display: inline;" method="post" action="{{ route('customers.destroy',[ 'customers' => $c->id]) }}">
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