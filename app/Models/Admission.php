<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Admission extends Model
{
    protected $fillable = [
        'application_number', 'course_id', 'student_name', 'date_of_birth',
        'gender', 'b_form_or_cnic', 'previous_education', 'guardian_name',
        'guardian_cnic', 'phone', 'whatsapp', 'address',
        'student_photo', 'document_path', 'status', 'admin_remarks',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    protected static function booted(): void
    {
        static::creating(function (Admission $admission) {
            if (! $admission->application_number) {
                $year = now()->year;
                $nextId = (static::max('id') ?? 0) + 1;
                $admission->application_number = sprintf('ADM-%d-%04d', $year, $nextId);
            }
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function student(): \Illuminate\Database\Eloquent\Relations\HasOne
{
    return $this->hasOne(Student::class);
}

}