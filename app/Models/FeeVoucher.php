<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeVoucher extends Model
{
    protected $fillable = [
        'voucher_number',
        'student_id',
        'course_id',
        'billing_month',
        'amount',
        'due_date',
        'status',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (FeeVoucher $voucher) {
            if (! $voucher->voucher_number) {
                $nextId = (static::max('id') ?? 0) + 1;
                $monthCompact = str_replace('-', '', $voucher->billing_month ?: now()->format('Ym'));
                $voucher->voucher_number = sprintf('FEE-%s-%04d', $monthCompact, $nextId);
            }
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}