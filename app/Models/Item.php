<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'type',
        'name',
        'category',
        'campus_region',
        'campus_location',
        'reported_at',
        'photo_path',
        'description',
        'is_deposited',
        'status',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'is_deposited' => 'boolean',
    ];
}