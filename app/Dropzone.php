<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Dropzone extends Model
{
    use SoftDeletes;

    protected $table = 'dropzone';
    protected $fillable = ['name', 'description'];

    protected $dates = ['deleted_at'];

    public function schedules()
    {
        return $this->belongsToMany('App\Schedule')
                    ->withTimestamps()
                    ->withPivot('is_enabled', 'exception_from', 'exception_to');
    }

    public function exceptions()
    {
        return $this->belongsToMany('App\Exception')
                    ->withTimestamps();
    }

    public function jumps()
    {
        return $this->belongsToMany('App\Jump')
                    ->withTimestamps()
                    ->withPivot('zone_price');
    }

    public function multimedia()
    {
        return $this->belongsToMany('App\Multimedia')
                    ->withTimestamps();
    }

    public function offers()
    {
        return $this->belongsToMany('App\Offer')
                    ->withTimestamps()
                    ->withPivot('is_enabled', 'has_price');
    }
    
    public function bookings()
    {
        return $this->hasMany('App\Booking');
    }

    public function promotions()
    {
        return $this->hasMany('App\Promotion');
    }

    public function appConfigs()
    {
        return $this->belongsToMany('App\AppConfig', 'dropzone_app_config')
                    ->withTimestamps();
    }

    public function getConfigByName($name)
    {
        return $this->appConfigs()
            ->where('status', 'ENABLED')
            ->whereNull('deleted_at')
            ->where('name', $name)
            ->first();
    }

    public function getPromoActive()
    {
        return $this->promotions()
            ->where('is_active_to', '>=', Carbon::now('America/Mexico_City'))
            ->where('is_active_from', '<=', Carbon::now('America/Mexico_City'))
            ->first();
    }
    
    public function bookingsPax($week = null)
    {
        $monday = null;
        $sunday = null;

        if ($week == null) {
            $monday = Carbon::today();
            if ($monday->dayOfWeek != Carbon::MONDAY) {
                $monday = new Carbon('last monday');
            }
            $sunday = $monday->copy()->addDays(7);
        } else {
            $week = Carbon::parse($week);
            $monday = null;
            if ($week->dayOfWeek == Carbon::MONDAY) {
                $monday = $week;
            } else {
                $monday = Carbon::parse('last monday');
            }

            $sunday = $monday->copy()->addDays(7);
        }

        $monday->setTime(0, 0, 0);
        $sunday->setTime(23, 59, 59);

        $count = DB::table('booking')
                    ->select('booking.id', 'booking.code,booking_customer.customer_id')
                    ->join('booking_customer', 'booking.id', '=', 'booking_customer.booking_id')
                    ->whereBetween('booking.jump_date', array($monday,$sunday))
                    ->where('dropzone_id', $this->id)
                    ->whereNull('booking.deleted_at')
                    ->where('booking.is_pending', false)
                    ->count();
        return $count;
    }

    public function delete()
    {
        if ($this->exists) {
            $this->schedules()->delete();
            $this->exceptions()->delete();
            $this->jumps()->delete();
            $this->multimedia()->delete();
            $this->bookings()->delete();
        }

        parent::delete();
    }

    public function getReservations()
    {
        $now = Carbon::today();
        $startweek = $now->copy();
        $endWeek = new Carbon('next sunday');
        switch ($now->dayOfWeek) {
            case 1:
                break;
            case 2:
                $startweek = new Carbon('last monday');
                break;
            case 3:
                $startweek = new Carbon('last monday');
                break;
            case 4:
                $startweek = new Carbon('last monday');
                break;
            case 5:
                $startweek = new Carbon('last monday');
                break;
            case 6:
                $startweek = new Carbon('last monday');
                break;
            case 7:
                $startweek = new Carbon('next monday');
                break;
            default:
                break;
        }

        $r = Booking::whereBetween('jump_date', [ $startweek->format('d-m-Y'), $endWeek->format('d-m-Y') ])
            ->where('dropzone_id', $this->id)
            ->get();
        return $r;
    }

    public function getReservationsPeople()
    {
        $now = Carbon::today();
        $startweek = $now->copy();
        $endWeek = new Carbon('next sunday');
        switch ($now->dayOfWeek) {
            case 1:
                break;
            case 2:
                $startweek = new Carbon('last monday');
                break;
            case 3:
                $startweek = new Carbon('last monday');
                break;
            case 4:
                $startweek = new Carbon('last monday');
                break;
            case 5:
                $startweek = new Carbon('last monday');
                break;
            case 6:
                $startweek = new Carbon('last monday');
                break;
            case 7:
                $startweek = new Carbon('next monday');
                break;
            default:
                break;
        }

        $r = Booking::whereBetween('jump_date', [ $startweek->format('Y-m-d'), $endWeek->format('Y-m-d') ])
            ->where('dropzone_id', $this->id)
            ->get();
        return $r;
    }

    public function getReservationTotalByDay($d)
    {
        $date = Carbon::parse($d);
        /*
        $r = Booking::where('jump_date','=', $date->format('Y-m-d'))
            ->where('dropzone_id',$this->id)
            ->get();

       $counter = 0;
        foreach($r as $b){
            $counter += $b->customers->count();
        }
        */

        $count = DB::table('booking')
            ->select('booking.id', 'booking.code,booking_customer.customer_id')
            ->join('booking_customer', 'booking.id', '=', 'booking_customer.booking_id')
            ->where('booking.jump_date', '=', $date->format('Y-m-d'))
            ->where('booking.dropzone_id', $this->id)
            ->where('booking.is_pending', false)
            ->whereNull('booking.deleted_at')
            ->count();

        return $count.' PAX';
    }


    public function getBookingsHours($d, $h)
    {

        $date = Carbon::parse($d);
        $hour = Carbon::parse($h);

        $r = DB::table('booking')
            ->where('jump_date', $date->format('Y-m-d'))
            ->where('dropzone_id', $this->id)
            ->where('jump_time', $hour)
            ->where('is_pending', false)
            ->whereNull('booking.deleted_at')
            ->count();

        return ($r > 0) ? $r : 0;
    }

    public function getBookingsPaxHours($d, $h)
    {
        $date = Carbon::parse($d);
        $hour = Carbon::parse($h);

        $count = DB::table('booking')
            ->select('booking.id', 'booking.code,booking_customer.customer_id')
            ->join('booking_customer', 'booking.id', '=', 'booking_customer.booking_id')
            ->where('booking.jump_date', '=', $date->format('Y-m-d'))
            ->where('booking.jump_time', '=', $hour)
            ->where('booking.dropzone_id', $this->id)
            ->where('booking.is_pending', false)
            ->whereNull('booking.deleted_at')
            ->count();

        return $count;
    }

    public function getBookingsPaxPercentage($d, $h)
    {
        $paxHours = $this->getBookingsPaxHours($d, $h);
        $schHours = $this->getSchedulesHours($d->format('l'), $h)->capacity;
        if ($paxHours!=0 and $schHours!=0) {
            return round(($paxHours/$schHours) * 100);
        } else {
            return 0;
        }
    }

    public function getDataByHour($h, $d)
    {

        $date = Carbon::parse($d);
        $hourStart = Carbon::parse($h);
        $hourStart->day($date->day);
        $hourStart->subHour();
        $hourEnd = $hourStart->copy()->addHour(1);

        $r = Booking::where('jump_date', $date->format('Y-m-d'))
            ->where('jump_time', '>=', $hourStart->format('H:i:s'))
            ->where('jump_time', '<', $hourEnd->format('H:i:s'))
            ->where('dropzone_id', $this->id)
            ->get();

        return $r;
    }

    public function getSchedulesHours($weekday, $h)
    {
        return
             DB::table('schedule')
                ->join('dropzone_schedule', 'schedule.id', '=', 'dropzone_schedule.schedule_id')
                ->where('dropzone_schedule.dropzone_id', $this->id)
                ->where('day_week', strtoupper($weekday))
                ->where('hour', $h)
                 ->whereNull('deleted_at')
                 ->first();
    }

    public function getThisWeekBookingCount($week = null)
    {
        $monday = null;
        $sunday = null;

        if ($week == null) {
            $monday = Carbon::today();
            if ($monday->dayOfWeek!=Carbon::MONDAY) {
                $monday = new Carbon('last monday');
            }
            $sunday = $monday->copy()->addDays(7);
        } else {
            $week = Carbon::parse($week);
            if ($week->dayOfWeek==Carbon::MONDAY) {
                $monday = $week;
            } else {
                $monday = Carbon::parse('last monday');
            }
            $sunday = $monday->copy()->addDays(7);
        }

        $monday->setTime(0, 0, 0);
        $sunday->setTime(23, 59, 59);
        return $this
                ->bookings()
                ->whereBetween('jump_date', array($monday,$sunday))
                ->where('is_pending', false)
                ->count();
    }

    public function getExceptionHour($d, $h)
    {
        $date = Carbon::parse($d);
        $hour = Carbon::parse($h);

        return
            DB::table('exception')
                ->join('dropzone_exception', 'exception.id', '=', 'dropzone_exception.exception_id')
                ->where('dropzone_exception.dropzone_id', $this->id)
                ->where('date', '=', $date->format('Y-m-d'))
                ->where('hour', '=', $hour)
                ->whereNull('exception.deleted_at')
                ->first();
    }

    public function getWeekBookingCount($weekStart)
    {
        $monday = Carbon::parse($weekStart);
        $sunday = $monday->copy()->addDays(7);

        $bookings = $this->bookings()->
        whereBetween('jump_date', array($monday,$sunday))->
        get();

        return $bookings;
    }
}
