<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrayerTime extends Model
{
    protected $fillable = ['prayer_name', 'adhan_time', 'jamaat_time', 'sort_order'];
}