<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $table = 'payment';
    protected $fillable = [
        'booking_id',
        'customer_id',
        'type',
        'concept',
        'amount',
        'transaction_string',
        'currency',
        'additional_data',
        'is_verified',
        'is_conciliated',
        'is_conciliated_by',
        'created_at',
        'user_id',
    ];

    protected $dates = ['deleted_at'];

    public function getCustomerFullName()
    {
        $c = Customer::find($this->customer_id);
        if ($c!=null) {
            return $c->first_name.' '.$c->last_name;
        } else {
            return 'N/A';
        }
    }

    public function booking()
    {
        return $this->belongsTo('App\Booking');
    }

    public function conciliatedBy()
    {
        return User::find($this->is_conciliated_by);
    }
}
