<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use SoftDeletes;
    protected $table = 'offer';


    protected $fillable = [
        'code','description','type','price'
    ];

    public function bookings()
    {
        return $this->belongsToMany('App\Dropzone')
            ->withTimestamps()
            ->withPivot('is_enabled', 'has_price');
    }
}
