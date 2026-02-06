<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $table = 'customer';
    protected $fillable = [
        'first_name', 'last_name', 'identification', 'email', 'phone', 'phone_work', 'phone_mobile', 'user_id',
    ];

    protected $dates = ['deleted_at'];

    public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }

    public function bookings()
    {
        return $this->belongsToMany('App\Booking')
            ->withTimestamps()
            ->withPivot('jump_id', 'multimedia_id', 'is_leader', 'has_confirmed', 'has_jumped', 'has_deposit', 'has_price', 'clave_promo', 'clave_budget');
    }

    public function getPayments($id)
    {
        $payments = Payment::where('booking_id', $id)->where('customer_id', $this->id)->get();
        $p=0;
        foreach ($payments as $pay) {
            if ($pay->is_verified) {
                $p += $pay->amount;
            }
        }
        return $p;
    }

    public function fullName()
    {
        return $this->first_name.' '.$this->last_name;
    }
}
