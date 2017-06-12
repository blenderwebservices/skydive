@extends('layouts.admin')

@section('title', 'Dropzone Data')

@section('subtitle', 'All Data for '.$dz->name)

@section('content')
    <div class="box box-widget widget-user">
        <!-- Add the bg color to the header using any of the bg-* classes -->
        <div class="widget-user-header bg-aqua-active">
            <h3 class="widget-user-username">{{ $dz->name }}</h3>
            <h5 class="widget-user-desc">{{ $dz->description }}</h5>
        </div>
        <div class="widget-user-image">
            <img class="img-circle" src="" alt="Dropzone Avatar">
        </div>
        <div class="box-footer">
            <div class="row">
                <div class="col-sm-4 border-right">
                    <div class="description-block">
                        <h5 class="description-header">{{ $dz->bookings->count() }}</h5>
                        <span class="description-text">Bookings</span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-4 border-right">
                    <div class="description-block">
                        <h5 class="description-header">-</h5>
                        <span class="description-text">Jumpers this week</span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-4">
                    <div class="description-block">
                        <h5 class="description-header">$ -</h5>
                        <span class="description-text">Aprox. Earnings</span>
                    </div>
                    <!-- /.description-block -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li>
                        <a href="#jumps" data-toggle="tab" aria-expanded="false">Jumps</a>
                    </li>
                    <li>
                        <a href="#multimedia" data-toggle="tab" aria-expanded="false">Multimedia</a>
                    </li>
                    <li>
                        <a href="#offers" data-toggle="tab" aria-expanded="false">Offers</a>
                    </li>
                    <li>
                        <a href="#schedules" data-toggle="tab" aria-expanded="false">Schedules</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="jumps">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="box box-solid box-primary">
                                    <div class="box-header">
                                        <h3 class="box-title">Associated Jumps</h3>
                                    </div>
                                    <div class="box-body">
                                        <div class="col-sm-6 col-xs-12">
                                            <h4>Available</h4>
                                            <form role="form" method="post"  action="{{ route('admin.dropzones.attach',[$dz->id]) }}">
                                                {{ csrf_field() }}
                                                <select class="form-control" size="5" name="jump">
                                                    @foreach($jumps as $j)
                                                        <option value="{{ $j->id }}">{{ $j->description.' $'.$j->desired_price }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-flat btn-success btn-block">Associate</button>
                                            </form>
                                        </div>
                                        <div class="col-sm-6 col-xs-12">
                                            <h4>Currently in {{ $dz->name }}</h4>
                                            <form role="form" method="post"  action="{{ route('admin.dropzones.detach',[$dz->id]) }}">
                                                {{ csrf_field() }}
                                                <select class="form-control" size="5" name="jump">
                                                    @if($dz->jumps->count() >0 )
                                                        @foreach($dz->jumps as $j)
                                                            <option value="{{ $j->id }}">{{ $j->description.' $'.$j->desired_price }}</option>
                                                        @endforeach
                                                    @else
                                                        <option disabled> No Data </option>
                                                    @endif
                                                </select>
                                                <button type="submit" class="btn btn-flat btn-danger btn-block">Disassociate</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="offers">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="box box-solid box-primary">
                                    <div class="box-header">
                                        <h3 class="box-title">Associated Jumps</h3>
                                    </div>
                                    <div class="box-body">
                                        <div class="col-sm-6 col-xs-12">
                                            <h4>Available</h4>
                                            <form role="form" method="post"  action="{{ route('admin.dropzones.attach',[$dz->id]) }}">
                                                {{ csrf_field() }}
                                                <select class="form-control" size="5" name="offer">
                                                    @foreach($offers as $o)
                                                        <option value="{{ $o->id }}">{{ '('.$o->code.') '.$o->description.' $'.$o->price }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-flat btn-success btn-block">Associate</button>
                                            </form>
                                        </div>
                                        <div class="col-sm-6 col-xs-12">
                                            <h4>Currently in {{ $dz->name }}</h4>
                                            <form role="form" method="post"  action="{{ route('admin.dropzones.detach',[$dz->id]) }}">
                                                {{ csrf_field() }}
                                                <select class="form-control" size="5" name="offer">
                                                    @if($dz->offers->count() >0 )
                                                        @foreach($dz->offers as $o)
                                                            <option value="{{ $o->id }}">{{ '('.$o->code.') '.$o->description.' $'.$o->price }}</option>
                                                        @endforeach
                                                    @else
                                                        <option disabled> No Data </option>
                                                    @endif
                                                </select>
                                                <button type="submit" class="btn btn-flat btn-danger btn-block">Disassociate</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="multimedia">
                        <div class="row">
                            <div class="col-xs-12">
                                <div class="box box-solid box-success">
                                    <div class="box-header">
                                        <h3 class="box-title">Associated Multimedia</h3>
                                    </div>
                                    <div class="box-body">
                                        <div class="col-sm-6 col-xs-12">
                                            <h4>Available</h4>
                                            <form role="form" method="post"  action="{{ route('admin.dropzones.attach',[$dz->id]) }}">
                                                {{ csrf_field() }}
                                                <select class="form-control" size="5" name="multimedia">
                                                    @foreach($multimedia as $m)
                                                        <option value="{{ $m->id }}">{{ $m->name.' $'.$m->price }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-flat btn-success btn-block">Associate</button>
                                            </form>
                                        </div>
                                        <div class="col-sm-6 col-xs-12">
                                            <h4>Currently in {{ $dz->name }}</h4>
                                            <form role="form" method="post"  action="{{ route('admin.dropzones.detach',[$dz->id]) }}">
                                                {{ csrf_field() }}
                                                <select class="form-control" size="5" name="multimedia">
                                                    @if($dz->multimedia->count() >0 )
                                                        @foreach($dz->multimedia as $m)
                                                            <option value="{{ $m->id }}">{{ $m->name.' $'.$m->price }}</option>
                                                        @endforeach
                                                    @else
                                                        <option disabled> No Data </option>
                                                    @endif
                                                </select>
                                                <button type="submit" class="btn btn-flat btn-danger btn-block">Disassociate</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="schedules">
                        <div class="row" >
                            <div class="col-xs-12">
                                <div class="box box-solid box-warning">
                                    <div class="box-header">
                                        <h3 class="box-title">Associated Schedules</h3>
                                    </div>
                                    <div class="box-body">
                                        <div class="col-sm-4 col-xs-12">
                                            <h4>Available</h4>
                                            <form role="form" method="post"  action="{{ route('admin.dropzones.attach',[$dz->id]) }}">
                                                {{ csrf_field() }}
                                                <select class="form-control" size="10" name="schedule">
                                                    @foreach($schedules as $s)
                                                        <option value="{{ $s->id }}">{{ $s->day_week.' '.$s->hour.' ('.$s->capacity.')' }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn btn-flat btn-success btn-block">Associate</button>
                                            </form>
                                        </div>
                                        <div class="col-sm-4 col-xs-12" >
                                            <h4>Currently in {{ $dz->name }}</h4>
                                            <form role="form" method="post"  action="{{ route('admin.dropzones.detach',[$dz->id]) }}">
                                                {{ csrf_field() }}
                                                <select class="form-control" size="10" name="schedule">
                                                    @if($dz->schedules->count() >0 )
                                                        @foreach($dz->schedules as $s)
                                                            <option value="{{ $s->id }}">{{ $s->day_week.' '.$s->hour.' ('.$s->capacity.')' }}</option>
                                                        @endforeach
                                                    @else
                                                        <option disabled> No Data </option>
                                                    @endif
                                                </select>
                                                <button type="submit" class="btn btn-flat btn-danger btn-block">Disassociate</button>
                                            </form>
                                        </div>
                                        <div class="col-sm-4 col-xs-12" style="max-height: 300px; overflow: scroll;">
                                            <form action="{{ route('admin.dropzones.schedule.update',['dropzones'=>$dz->id]) }}" method="post">
                                                {{ csrf_field() }}
                                            <h4>Enabled in {{ $dz->name }} <input type="submit" value="Update" class="btn btn-sm btn-flat btn-warning"/></h4>
                                            <div class="row">
                                                <label for="select_all">
                                                    <input class="" type="checkbox" id="select_all"> Select All
                                                </label>
                                            </div>
                                            <div class="row">
                                                <table class="table table-responsive">
                                                    @foreach($dz->schedules as $s)
                                                            <tr>
                                                                <td>
                                                                    @if($s->pivot->is_enabled == true)
                                                                        <input type="checkbox" name="schedule[{{ $s->id }}]" checked="checked" value="{{ $s->hour }}">
                                                                    @else
                                                                        <input type="checkbox" name="schedule[{{ $s->id }}]" value="{{ $s->hour }}">
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <label for="schedule">
                                                                        {{ $s->day_week.' '.$s->hour }}
                                                                    </label>
                                                                </td>
                                                                <td>
                                                                    @if($s->pivot->is_enabled == true)
                                                                        <span class="label label-success" type="submit"><i class="fa fa-check"></i></span>
                                                                    @else
                                                                        <span class="label label-warning" type="submit"><i class="fa fa-times"></i></span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                    @endforeach
                                                </table>
                                            </div>
                                           </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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

            $('#select_all').change(function() {
                var checkboxes = $( '[type=checkbox]' );//$(this).closest('form').find(':checkbox');
                if($(this).is(':checked')) {
                    checkboxes.prop('checked', true);
                } else {
                    checkboxes.prop('checked', false);
                }
            });
        } );

    </script>
@endsection