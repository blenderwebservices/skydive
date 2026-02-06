<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promotion extends Model
{
    use SoftDeletes;
    protected $table = 'promotions';


    protected $fillable = [
        'code',
        'dropzone_id',
        'min_pax' ,
        'max_pax' ,
        'promo_amount' ,
        'is_active',
        'is_active_from',
        'is_active_to' ,

        'template_booking',
        'template_mail',
        'template_invite',
    ];

    protected $dates = ['deleted_at'];

    public function bookings()
    {
        return $this->hasMany('App\Booking');
    }

    public function dropzone()
    {
        return $this->belongsTo('App\Dropzone');
    }
}
