<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Referral extends Model
{
    use SoftDeletes;
    protected $table = 'referral';


    protected $fillable = [
        'code',
        'referredBy_code' ,
        'referredBy_id' ,
        'taken_flag',
        'taken_booking_code',
        'taken_booking_id' ,
        'date',
        'is_confirmed',
        'amount',
    ];

    protected $dates = ['deleted_at'];

<<<<<<< HEAD
    public function getSon(){
        return Booking::find($this->taken_booking_id);
    }

    public function getParent (){
        return Booking::find($this->referredBy_id);
=======
    public function getParent(){
        return Booking::find($this->referredBy_id);
    }

    public function getChild(){
        return Booking::find($this->taken_booking_id);
>>>>>>> 4b277a2bb5ef476c708739797ed0f97456c6b76a
    }

}
