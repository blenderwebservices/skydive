<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes;

    protected $table = 'leads';
    protected $fillable = [
        'id',
        'promo_code',
        'first_name',
        'last_name',
        'age',
        'sex',
        'address1',
        'address2',
        'state',
        'country',
        'phone',
        'phone2',
        'email',
        'organization',
        'comments',
        'source',
        'flag_subs'
    ];

    protected $dates = ['deleted_at'];
}
