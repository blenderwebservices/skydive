

@extends('layouts.admin')

@section('title', 'Promotions')

@section('subtitle', 'All Promotion data')

@section('content')
    <div class="row">
        <div class="col-xs-12">
            <div class="panel">
                <div class="panel-body">
                    <div class="btn-group block">
                        <a href="{{ route('promotions.create') }}" class="btn btn-primary"><i class="fa fa-plus-circle"></i>&nbsp;Add Promotion</a>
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
                            <td>Code</td>
                            <td>DZ</td>
                            <td>Limitations</td>
                            <td>Is Active</td>
                            <td>Deadlines</td>
                            <td>&nbsp;</td>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <td>Code</td>
                            <td>DZ</td>
                            <td>Limitations</td>
                            <td>Is Active</td>
                            <td>Deadlines</td>
                            <td>&nbsp;</td>
                        </tr>
                        </tfoot>
                        <tbody>
                        @foreach($promos as $r)
                            <tr>
                                <td>{{ $r->code }}</td>
                                <td>
                                    @if($r->dropzone_id!=0)
                                        {{ $r->dropzone->name }}
                                    @else
                                        *All Drop Zones*
                                    @endif
                                </td>
                                <td>
                                    From {{ $r->min_pax }} to {{ $r->max_pax }} pax
                                </td>
                                <td>
                                    @if($r->is_active)
                                        <p class="label label-success">Active</p>
                                        <a href="{{ route('promotions.deactivate',[$r->id]) }}" class="btn btn-sm btn-flat btn-warning" >
                                            <i class="fa fa-times-circle-o"></i>
                                        </a>
                                    @else
                                        <p class="label label-warning">Inactive</p>
                                        <a href="{{ route('promotions.activate',[$r->id]) }}" class="btn btn-sm btn-flat btn-success" >
                                            <i class="fa fa-check-circle-o"></i>
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    {{ $r->is_active_from }} /
                                    {{ $r->is_active_to }}
                                </td>
                                <td>
                                    <div class="btn-group-sm">
                                        <a href="{{ route('promotions.edit',[$r->id]) }}" class="btn btn-sm btn-warning">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form style="display: inline;" method="post" action="{{ route('promotions.destroy',[ $r->id]) }}">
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