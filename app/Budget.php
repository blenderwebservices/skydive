<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class budget extends Model
{
    use SoftDeletes;

    protected $table = 'budgets';
    protected $fillable = [
        'name',
        'oscode', // Codigo para el segmento de OneSignal
        'description', // Descripcion
        'type',  // 1 - Cliente Directo, 2 - Cliente Frecuente
        'staff', // 1 o 0 - Cliente tipo interno
        'agency' // 1 o 0 - Cliente tipo agencia.
    ];

    protected $dates = ['deleted_at'];

    public function bookings()
    {
        return $this->belongsToMany('App\Booking');

    }

}
