<?php

namespace App;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name', 'last_name' , 'email', 'password', 'is_partner', 'is_partner_commission','dropzone', 'reference'
    ];
    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $dates = ['deleted_at'];

    public function bookings()
    {
        return $this->hasMany('App\Booking');
    }

    public function customer()
    {
        return $this->hasOne('App\Customer');
    }

    public function logs()
    {
        return $this->hasMany('App\Log');
    }
}
