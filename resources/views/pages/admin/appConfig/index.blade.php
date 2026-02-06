

@extends('layouts.admin')

@section('title', 'App Config')

@section('subtitle', 'Configurations Options')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('app-config.create') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;Add New Configuration</a>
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
                            <td>Status</td>
                            <td>Options</td>
                            <td>DZ's Attached</td>
                            <td>Actions</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            
                            <td>Name</td>
                            <td>Status</td>
                            <td>Options</td>
                            <td>DZ's Attached</td>
                            <td>Actions</td>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($configs as $config)
                            <tr>
                                <td>{{ $config->name }}</td>
                                <td>{{ $config->status }}</td>
                                <td>{{ $config->options }}</td>
                                <td>
                                    @foreach($config->dropzones as $dz)
                                        {{$dz->name}} <br>
                                    @endforeach
                                </td>
                                <td>
                                    <div class="btn-group-sm">
                                        <a href="{{ route('app-config.edit',['app_config'=>$config->id]) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form style="display: inline;" method="post" action="{{ route('app-config.destroy',[ 'app_config' => $config->id]) }}">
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