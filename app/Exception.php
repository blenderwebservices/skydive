<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exception extends Model
{
    use SoftDeletes;

    protected $table = 'exception';
    protected $fillable = [
        'description', 'hour', 'date', 'capacity', 'is_enabled',
    ];

    protected $dates = ['deleted_at'];

    public function dropzones()
    {
        return $this->belongsToMany('App\Dropzone')->withTimestamps();
    }
}
