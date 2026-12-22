<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'roll_number',
        'admission_id',
        'course_id',
        'student_name',
        'date_of_birth',
        'gender',
        'b_form_or_cnic',
        'guardian_name',
        'guardian_cnic',
        'phone',
        'whatsapp',
        'address',
        'enrolled_at',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enrolled_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Student $student) {
            if (! $student->roll_number) {
                $year = now()->year;
                $nextId = (static::max('id') ?? 0) + 1;
                $student->roll_number = sprintf('STD-%d-%04d', $year, $nextId);
            }
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function attendances(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Attendance::class);
}

public function feeVouchers(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(FeeVoucher::class);
}
}