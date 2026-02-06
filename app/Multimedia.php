<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Multimedia extends Model
{
    use SoftDeletes;

    protected $table = 'multimedia';
    protected $fillable = [
        'description', 'name', 'price',
    ];

    protected $dates = ['deleted_at'];

    public function dropzones()
    {
        return $this->belongsToMany('App\Dropzone')
            ->withTimestamps();
    }
}
