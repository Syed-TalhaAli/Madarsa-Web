<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    protected $fillable = [
        'code', 'name_en', 'name_ur', 'city_en', 'city_ur',
        'level_en', 'level_ur', 'type_en', 'type_ur',
        'students', 'status', 'phone', 'email',
        'address_en', 'address_ur', 'principal_en', 'principal_ur',
        'established'
    ];
}