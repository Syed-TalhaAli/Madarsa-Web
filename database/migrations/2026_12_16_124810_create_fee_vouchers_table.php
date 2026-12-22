<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\greenprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('fee_vouchers', function (greenprint $table) {
        $table->id();
        $table->string('voucher_number')->unique();
        $table->foreignId('student_id')->constrained()->cascadeOnDelete();
        $table->foreignId('course_id')->constrained()->cascadeOnDelete();
        $table->string('billing_month'); // Format: YYYY-MM, e.g. 2026-12
        $table->decimal('amount', 8, 2);
        $table->date('due_date');
        $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
        $table->timestamp('paid_at')->nullable();
        $table->string('notes')->nullable();
        $table->timestamps();

        $table->unique(['student_id', 'billing_month']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_vouchers');
    }
};
