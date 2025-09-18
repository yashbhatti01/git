<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'make',
        'model',
        'year',
        'price',
        'description',
        'image',
        'video',
        'features'
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
    ];
}
