<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jump extends Model
{
    use SoftDeletes;

    protected $table = 'jump';
    protected $fillable = [
        'id',
        'description',
        'type',
        'altitude',
        'template_mail',
        'desired_price',
        'desired_deposit',
        'online_enabled',
        'online_deposit',
        'min_users',
        'max_users',
        'msi'
    ];

    protected $dates = ['deleted_at'];

    public function dropzones()
    {
        return $this->belongsToMany('App\Dropzone')
            ->withTimestamps()
            ->withPivot('zone_price');
    }
}
