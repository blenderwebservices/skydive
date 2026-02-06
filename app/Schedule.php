<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class Schedule extends Model
{
    use SoftDeletes;

    protected $table = 'schedule';
    protected $fillable = [
        'description', 'hour', 'day_week', 'capacity', 'is_enabled',
    ];

    protected $dates = ['deleted_at'];

    public function dropzones()
    {
        return $this->belongsToMany('App\Dropzone')->withTimestamps()->withPivot('is_enabled', 'exception_from', 'exception_to');
    }

    public function actualCapacity($d)
    {
        $date = Carbon::parse($d);
        $bookings = Booking::where('jump_date', $date)
            ->where('jump_time', $this->hour)
            ->get();

        if ($bookings->count()>0) {
            $counter = 0;
            foreach ($bookings as $b) {
                $counter+=$b->customers->count();
            }
            return ($this->capacity-$counter);
        } else {
            return $this->capacity;
        }
    }
}
