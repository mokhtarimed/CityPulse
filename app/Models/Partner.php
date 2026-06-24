<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'type',
        'city',
        'address',
        'phone',
        'latitude',
        'longitude',
        'activation_code',
        'is_active',
        'is_24h',
    ];
}