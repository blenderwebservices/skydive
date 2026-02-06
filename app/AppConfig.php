<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppConfig extends Model
{
    use SoftDeletes;

    protected $table = 'app_config';
    protected $fillable = [
        'id',
        'name',
        'options', // Actual Config Values
        'status' // Status (Enabled / Disabled)
    ];

    protected $dates = ['deleted_at'];

    public function dropzones()
    {
        return $this->belongsToMany('App\Dropzone', 'dropzone_app_config')
            ->withTimestamps();
    }
}
