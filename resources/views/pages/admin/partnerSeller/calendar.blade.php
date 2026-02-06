<?php use Carbon\Carbon; ?>
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('header-scripts')

@endsection

@section('content')
    <div class="row">
        @foreach(\App\Dropzone::all() as $d)
            @if(\Cartalyst\Sentinel\Laravel\Facades\Sentinel::getUser()->dropzone==$d->id)
                @if(\App\Dropzone::all()->count()%4==0)
                    <div class="col-lg-3 col-xs-6">
                @else
                    <div class="col-lg-4 col-xs-6">
                @endif
                        <!-- small box -->
                @if($d->id==2)
                    <div class="small-box bg-red">
                @elseif($d->id==3)
                    <div class="small-box bg-yellow">
                @elseif($d->id==1)
                    <div class="small-box bg-aqua">
                @endif
                        <div class="inner">
                            <h3>{{ $d->bookingsPax() }} PAX<small style="color: whitesmoke;"> / {{ $d->getThisWeekBookingCount() }} Bookings</small></h3>
                            <a href="{{ route('partner.month',['dropzone'=>$d->id]) }}" style="text-decoration: none; color: white">{{ title_case($d->name) }} <small>Week of: {{ $weekStart->format('l d \o\f M, Y') }}</small></a>
                        </div>
                        <div class="icon">
                            <i class="ion ion-paper-airplane"></i>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
                        </div>

                                <?php
                                $todayHeader = Carbon::parse($weekStart);
                                $todayNextPrev = Carbon::parse($weekStart);
                                $tfoot = Carbon::parse($weekStart);
                                ?>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <input class="form-control" type="text" id="date" placeholder="Ir a Fecha">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="box">
                                            <div class="box-header text-center text-bold">
                                                <div class="">
                                                    <!--
                                                        <a href="{{ route('partner.month',[$dz->id,$todayNextPrev->subDays(7)->format('Y-m-d')]) }}" class="btn btn-default pull-left">
                                                        <i class="fa fa-arrow-circle-left"></i>
                                                        Prev. Week
                                                        </a>
                                                    -->
                                                    <a href="{{ route('partner.month',[$dz->id,$todayNextPrev->addDays(14)->format('Y-m-d')]) }}" class="btn btn-default pull-right">
                                                        Next Week
                                                        <i class="fa fa-arrow-circle-right"></i>
                                                    </a>
                                                </div>
                                                <h3> {{ title_case($dz->name) }} </h3>
                                            </div>                                           <!-- /.box-header -->
                                            <div class="box-body table-responsive">
                                                <table class="table table-responsive table-bordered table-hover ">
                                                    <thead>
                                                    <tr>
                                                        <th rowspan="3">Hour</th>
                                                        <th class="success" colspan="3" >Mon|Lun</th>
                                                        <th class="warning" colspan="3" >Tue|Mar</th>
                                                        <th class="info" colspan="3" >Wed|Mie</th>
                                                        <th class="success" colspan="3" >Thu|Jue</th>
                                                        <th class="warning" colspan="3" >Fri|Vie</th>
                                                        <th class="info" colspan="3" >Sat|Sab</th>
                                                        <th class="success" colspan="3" >Sun|Dom</th>
                                                    </tr>
                                                    <tr>
                                                        <th class="success" colspan="3" >
                                                            {{ $todayHeader->format('d/m') }}
                                                        </th>
                                                        <th class="warning" colspan="3" >
                                                            {{ $todayHeader->addDay()->format('d/m') }}

                                                        </th>
                                                        <th class="info" colspan="3" >
                                                            {{ $todayHeader->addDay()->format('d/m') }}

                                                        </th>
                                                        <th class="success" colspan="3" >
                                                            {{ $todayHeader->addDay()->format('d/m') }}

                                                        </th>
                                                        <th class="warning" colspan="3" >
                                                            {{ $todayHeader->addDay()->format('d/m') }}
                                                        </th>
                                                        <th class="info" colspan="3" >
                                                            {{ $todayHeader->addDay()->format('d/m') }}
                                                        </th>
                                                        <th class="success" colspan="3" >
                                                            {{ $todayHeader->addDay()->format('d/m') }}
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        @for($i=0;$i<7;$i++)
                                                            <th>S</th>
                                                            <th>Pax</th>
                                                            <th>%</th>
                                                        @endfor
                                                    </tr>

                                                    </thead>
                                                    <tfoot>
                                                    <tr>
                                                        <th> Hour/Total </th>
                                                        <td class="success" colspan="3" >{{ $dz->getReservationTotalByDay($tfoot) }} </td>
                                                        <td class="warning" colspan="3" >{{ $dz->getReservationTotalByDay($tfoot->addDay()) }} </td>
                                                        <td class="info" colspan="3" >{{ $dz->getReservationTotalByDay($tfoot->addDay()) }} </td>
                                                        <td class="success" colspan="3" >{{ $dz->getReservationTotalByDay($tfoot->addDay()) }} </td>
                                                        <td class="warning" colspan="3" >{{ $dz->getReservationTotalByDay($tfoot->addDay()) }} </td>
                                                        <td class="info" colspan="3" >{{ $dz->getReservationTotalByDay($tfoot->addDay()) }} </td>
                                                        <td class="success" colspan="3" >{{ $dz->getReservationTotalByDay($tfoot->addDay()) }} </td>
                                                    </tr>
                                                    </tfoot>
                                                    <tbody>
                                                    <?php
                                                    $weekdays = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
                                                    $hours = ['08:15','09:15','10:15','11:15','08:00','09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','16:15','17:00'];
                                                    $dates = [];
                                                    ?>
                                                    @foreach($hours as $h)
                                                        <?php
                                                        $today=$weekStart->copy();
                                                        ?>
                                                        <tr>
                                                            <td>{{ $h }}</td>
                                                            @foreach($weekdays as $w)
                                                                @if($dz->getSchedulesHours($w,$h)!=null)
                                                                    <td>
                                                                        <?php
                                                                        $count =$dz->getSchedulesHours($w, $h)->capacity-$dz->getBookingsPaxHours($today, $h);
                                                                        $ex = $dz->getExceptionHour($today, $h);

                                                                        if ($ex != null) {
                                                                            echo $ex->capacity;
                                                                        } else {
                                                                            if ($count<0) {
                                                                                echo 'Full';
                                                                            } else if ($count==0) {
                                                                                echo '&nbsp';
                                                                            } else {
                                                                                echo $count;
                                                                            }
                                                                        }

                                                                        ?>
                                                                    </td>
                                                                @else
                                                                    <td>
                                                                        <small>&nbsp;</small>
                                                                    </td>
                                                                @endif


                                                                @if($dz->getBookingsHours($today->format('Y-m-d'),$h)!=null and $dz->getSchedulesHours($w,$h)!=null)
                                                                    <td >
                                                                        <b>{{ $dz->getBookingsPaxHours($today,$h) }} Pax</b>
                                                                    </td>
                                                                    <?php
                                                                    $perc =  $dz->getBookingsPaxPercentage($today, $h);
                                                                    ?>

                                                                    @if($perc==0)
                                                                        <td class="success">
                                                                            <a class="child">
                                                                                <a href="{{ route('partner.bookings.new',[$dz->id , $h, $today->format('Y-m-d')]) }}">
                                                                                    <i class="fa fa-plus-circle"></i>
                                                                                </a>
                                                                            </a>
                                                                    @elseif($perc<70)
                                                                        <td class="success">
                                                                            <a href="{{ route('partner.bookings.new',[$dz->id , $h, $today->format('Y-m-d')]) }}">
                                                                                <i class="fa fa-plus-circle"></i>
                                                                            </a>
                                                                    @elseif($perc>=70 && $perc<100)
                                                                        <td class="warning">
                                                                            <a href="{{ route('partner.bookings.new',[$dz->id , $h, $today->format('Y-m-d')]) }}">
                                                                                <i class="fa fa-plus-circle"></i>
                                                                            </a>
                                                                    @elseif($perc>=100)
                                                                        <td class="danger">
                                                                            <a href="{{ route('partner.bookings.new',[$dz->id , $h, $today->format('Y-m-d')]) }}">
                                                                                <i class="fa fa-plus-circle"></i>
                                                                            </a>
                                                                            @endif

                                                                        </td>
                                                                    @else
                                                                        <td>
                                                                            <small>&nbsp;</small>
                                                                        </td>
                                                                        @if($dz->getSchedulesHours($w,$h)!=null && $dz->getSchedulesHours($w,$h)->capacity!=0)

                                                                            <td>
                                                                                <a href="{{ route('partner.bookings.new',[$dz->id , $h, $today->format('Y-m-d')]) }}"><i class="fa fa-plus-circle"></i></a>
                                                                            </td>

                                                                        @else
                                                                            <td>
                                                                                <small>&nbsp;</small>
                                                                            </td>
                                                                        @endif
                                                                    @endif
                                                                    <?php
                                                                    $today->addDay();
                                                                    ?>
                                                                    @endforeach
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
<script>
    $("#date").datepicker({
        dateFormat: 'yy-mm-dd',
        format: 'YYYY-mm-dd',
        onSelect: function(){
            var date = new Date($(this).datepicker('getDate'))
            console.log(date)
            window.location.href = '/admin/partner/2/' + date.toISOString().slice(0, 10)
        }
    });
</script>
@endsection
