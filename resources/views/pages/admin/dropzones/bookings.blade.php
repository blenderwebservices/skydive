<?php use Carbon\Carbon; ?>
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('header-scripts')

@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div id="box box-primary">
                <div>

                </div>
                <div class="box-body text-center table table-responsive hidden-sm hidden-md hidden-xs">
                    <?php  echo draw_calendar($date->month, $date->year); ?>
                </div>
                <div class="box-body text-center table table-responsive hidden-lg">
                    <?php  echo draw_calendar_responsive($date->month, $date->year); ?>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('page-scripts')

    <?php
    function draw_calendar($month, $year)
    {

        /* draw table */
        $calendar = '<table cellpadding="0" cellspacing="0" class="table table-responsive calendar">';

        /* table headings */
        $headings = array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
        $calendar.= '<tr class="calendar-row"><td class="calendar-day-head" colspan="7" style="font-size: 1.2em">'.Carbon::parse('01-'.$month.'-'.$year)->format('F').'</td></tr><tr class="calendar-row"><td class="calendar-day-head">'.implode('</td><td class="calendar-day-head">', $headings).'</td></tr>';

        /* days and weeks vars now ... */
        $running_day = date('w', mktime(0, 0, 0, $month, 1, $year));
        $days_in_month = date('t', mktime(0, 0, 0, $month, 1, $year));
        $days_in_this_week = 1;
        $day_counter = 0;
        $dates_array = array();

        /* row for week one */
        $calendar.= '<tr class="calendar-row">';

        /* print "blank" days until the first of the current week */
        for ($x = 0; $x < $running_day; $x++) :
            $calendar.= '<td class="calendar-day-np"> </td>';
            $days_in_this_week++;
        endfor;

        /* keep going with days.... */
        for ($list_day = 1; $list_day <= $days_in_month; $list_day++) :
            $calendar.= '<td class="calendar-day">';
            /* add in the day number */
            /** QUERY THE DATABASE FOR AN ENTRY FOR THIS DAY !!  IF MATCHES FOUND, PRINT THEM !! **/

            $queryDate = Carbon::create($year, $month, $list_day);
            $actualDate = Carbon::now();

            $bookingCount = \App\Booking::where('jump_date', $queryDate->toDateString())->get();

            if ($bookingCount->count()!=0) {
                $calendar.= '<span class="my-span">'.$list_day.'</span>';
                $calendar.= '<p class="block">'.$bookingCount->count().' Booking(s)</p>';
                $jumpers = 0;
                foreach ($bookingCount as $b) {
                    $jumpers += $b->customers->count();
                }
                $calendar.= '<p class="block">'.$jumpers.' Jumpers</p>';
            } else {
                $calendar.= '<span class="my-span-dis">'.$list_day.'</span>';
                $calendar.= '<p class="block">&nbsp;</p>';
                $calendar.= '<p class="block">&nbsp;</p>';
            }

            $bookings = \App\Booking::where('jump_date', $queryDate->format('Y-m-d'))
                    ->orderBy('jump_time')
                    ->get();
            $schedule = \App\Schedule::where('day_week', $queryDate->format('l'))
                    ->orderBy('hour')
                    ->get();
            if ($schedule->count()>0 || $bookingCount->count()>0) {
                $spotCounter = 0;
                $availability = 0;

                foreach ($schedule as $s) {
                    $availability += $s->capacity;
                }
                foreach ($bookings as $b) {
                    $spotCounter = $b->customers->count();
                }

                if (($availability-$spotCounter)>0) {
                    $percentage = ($spotCounter/$availability)*100;
                    $calendar.= '<p>'.($spotCounter).' of '.$availability.' places ('.round($percentage).'%)</p>';
                    $calendar.= '<a class="label label-success" href="/dashboard/checkdate/'.$queryDate->toDateString().'">Check</a>';
                } else {
                    $percentage = ($spotCounter/$availability)*100;
                    $calendar.= '<p>'.($spotCounter).' of '.$availability.' places ('.round($percentage).'%)</p>';
                    $calendar.= '<a class="label label-success" href="/dashboard/checkdate/'.$queryDate->toDateString().'">Check</a>';
                }

                if ($queryDate->gt($actualDate)) {
                } else if ($queryDate->format('d-m-Y')==$actualDate->format('d-m-Y')) {
                    $calendar.= '<a class="label label-default" href="/dashboard/checkdate/'.$queryDate->toDateString().'">Check</a>';
                } else {
                    $calendar.= '<a class="label label-default" href="/dashboard/checkdate/'.$queryDate->toDateString().'">Check</a>';
                }
            }

            $calendar.= '</td>';
            if ($running_day == 6) :
                $calendar.= '</tr>';
                if (($day_counter+1) != $days_in_month) :
                    $calendar.= '<tr class="calendar-row">';
                endif;
                $running_day = -1;
                $days_in_this_week = 0;
            endif;
            $days_in_this_week++;
            $running_day++;
            $day_counter++;
        endfor;

        /* finish the rest of the days in the week */
        if ($days_in_this_week < 8) :
            for ($x = 1; $x <= (8 - $days_in_this_week); $x++) :
                $calendar.= '<td class="calendar-day-np"> </td>';
            endfor;
        endif;

        /* final row */
        $calendar.= '</tr>';

        /* end the table */
        $calendar.= '</table>';

        /* all done, return result */
        return $calendar;
    }
    function draw_calendar_responsive($month, $year)
    {

        /* draw table */
        $calendar = '<table cellpadding="0" cellspacing="0" class="table table-responsive calendar">';

        /* table headings */
        $headings = array('Sun','Mon','Tue','Wed','Thu','Fri','Sat');
        $calendar.= '<tr class="calendar-row"><td class="calendar-day-head" colspan="7" style="font-size: 1.2em">'.
                Carbon::parse('01-'.$month.'-'.$year)->format('F').
                '</td></tr><tr class="calendar-row"><td class="calendar-day-head">'
                .implode('</td><td class="calendar-day-head">', $headings).'</td></tr>';

        /* days and weeks vars now ... */
        $running_day = date('w', mktime(0, 0, 0, $month, 1, $year));
        $days_in_month = date('t', mktime(0, 0, 0, $month, 1, $year));
        $days_in_this_week = 1;
        $day_counter = 0;
        $dates_array = array();

        /* row for week one */
        $calendar.= '<tr class="calendar-row">';

        /* print "blank" days until the first of the current week */
        for ($x = 0; $x < $running_day; $x++) :
            $calendar.= '<td class="calendar-day-np"> </td>';
            $days_in_this_week++;
        endfor;

        /* keep going with days.... */
        for ($list_day = 1; $list_day <= $days_in_month; $list_day++) :
            $calendar.= '<td class="calendar-day">';


            /** QUERY THE DATABASE FOR AN ENTRY FOR THIS DAY !!  IF MATCHES FOUND, PRINT THEM !! **/

            $queryDate = Carbon::create($year, $month, $list_day);
            $actualDate = Carbon::now();

            $bookingCount = \App\Booking::where('jump_date', $queryDate->toDateString())->get();

            if ($bookingCount->count()!=0) {
                $calendar.= '<span class="my-span">'.$list_day.'</span>';
                $calendar.= '<p class="block">'.$bookingCount->count().' Booking(s)</p>';
                $jumpers = 0;
                foreach ($bookingCount as $b) {
                    $jumpers += $b->customers->count();
                }
                $calendar.= '<p class="block">'.$jumpers.' Jumpers</p>';
            } else {
                $calendar.= '<span class="my-span-dis">'.$list_day.'</span>';
                $calendar.= '<p class="block">&nbsp;</p>';
                $calendar.= '<p class="block">&nbsp;</p>';
            }

            $bookings = \App\Booking::where('jump_date', $queryDate->format('Y-m-d'))
                    ->orderBy('jump_time')
                    ->get();
            $schedule = \App\Schedule::where('day_week', $queryDate->format('l'))
                    ->orderBy('hour')
                    ->get();
            if ($schedule->count()>0 || $bookingCount->count()>0) {
                $spotCounter = 0;
                $availability = 0;

                foreach ($schedule as $s) {
                    $availability += $s->capacity;
                }
                foreach ($bookings as $b) {
                    $spotCounter = $b->customers->count();
                }

                if (($availability-$spotCounter)>0) {
                    $percentage = ($spotCounter/$availability)*100;
                    $calendar.= '<p>'.($spotCounter).' of '.$availability.' places ('.round($percentage).'%)</p>';
                    $calendar.= '<a class="label label-success" href="/dashboard/checkdate/'.$queryDate->toDateString().'">Check</a>';
                } else {
                    $percentage = ($spotCounter/$availability)*100;
                    $calendar.= '<p>'.($spotCounter).' of '.$availability.' places ('.round($percentage).'%)</p>';
                    $calendar.= '<a class="label label-success" href="/dashboard/checkdate/'.$queryDate->toDateString().'">Check</a>';
                }

                if ($queryDate->gt($actualDate)) {
                } else if ($queryDate->format('d-m-Y')==$actualDate->format('d-m-Y')) {
                    $calendar.= '<a class="label label-default" href="/dashboard/checkdate/'.$queryDate->toDateString().'">Check</a>';
                } else {
                    $calendar.= '<a class="label label-default" href="/dashboard/checkdate/'.$queryDate->toDateString().'">Check</a>';
                }
            }

            $calendar.= '</td>';
            if ($running_day == 6) :
                $calendar.= '</tr>';
                if (($day_counter+1) != $days_in_month) :
                    $calendar.= '<tr class="calendar-row">';
                endif;
                $running_day = -1;
                $days_in_this_week = 0;
            endif;
            $days_in_this_week++;
            $running_day++;
            $day_counter++;
        endfor;

        /* finish the rest of the days in the week */
        if ($days_in_this_week < 8) :
            for ($x = 1; $x <= (8 - $days_in_this_week); $x++) :
                $calendar.= '<td class="calendar-day-np"> </td>';
            endfor;
        endif;

        /* final row */
        $calendar.= '</tr>';

        /* end the table */
        $calendar.= '</table>';

        /* all done, return result */
        return $calendar;
    }
    ?>

    <style>
        /* calendar */
        table.calendar {
            border-left: 0px;
        }
        tr.calendar-row {  }
        td.calendar-day {
            min-height:80px;
            font-size:11px;
            position:relative;
        } * html div.calendar-day {
              height:80px;
          }
        td.calendar-day:hover   { background:#eceff5; }
        td.calendar-day-np  {
            background:#eee;
            min-height:80px;
        } * html div.calendar-day-np {
              height:80px;
          }
        td.calendar-day-head {
            background:#3c8dbc;
            font-weight:bold;
            text-align:center;
            width:120px;
            padding:5px;
            color: white;
            border-bottom:1px solid #3c8dbc;
            border-top:1px solid #3c8dbc;
            border-right:1px solid #3c8dbc; }
        div.day-number      {
            background: #3c8dbc;
            padding:5px;
            color:#fff;
            font-weight:bold;
            float:right;
            margin:-5px -5px 0 0;
            width:20px;
            text-align:center;
        }
        /* shared */
        td.calendar-day, td.calendar-day-np {
            width:120px;
            text-decoration: none;
        }

        .table>tbody>tr>td.calendar-day{
            padding-top: 0;
            padding-right: 0;
            padding-left: 0;
            padding-bottom: 0;
        }
        .my-span-dis {
            display: inline-block;
            min-width: 100%;
            padding: 2px 0px;
            font-size: 12px;
            font-weight: bold;
            line-height: 1;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            background-color: rgba(152, 148, 151, 0.56);
        }
        .my-span {
            display: inline-block;
            min-width: 100%;
            padding: 2px 0px;
            font-size: 12px;
            font-weight: bold;
            line-height: 1;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            background-color: #3c8dbc;
        }
        p {
            margin-top: 5px;
            margin-botton: 5px;
        }
        .label{
            display: block;
            font-size: 100%;
            border-radius: 0%;
        }
    </style>

    <link rel='stylesheet' href='{{ asset('bower_components/AdminLTE/plugins/fullcalendar/fullcalendar.css') }}' />
    <script src='{{ asset('bower_components/moment/min/moment.min.js') }}'></script>
    <script src='{{ asset('bower_components/AdminLTE/plugins/fullcalendar/fullcalendar.js') }}'></script>
    <script>
        /* $(document).ready(function() {
         $('#calendar').fullCalendar({
         header: { center: 'month,agendaWeek' },
         events: {
         url: '{{ route('bookings.ajax.all') }}', // use the `url` property
         data: {
         },
         error: function() {
         alert('there was an error while fetching events!');
         },
         color: 'blue',   // a non-ajax option
         textColor: 'white' // a non-ajax option
         },
         dayClick: function() {
         alert('a day has been clicked!');
         }
         })

         });*/
    </script>

@endsection