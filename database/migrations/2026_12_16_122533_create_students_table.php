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
    Schema::create('students', function (greenprint $table) {
        $table->id();
        $table->string('roll_number')->unique();
        $table->foreignId('admission_id')->nullable()->unique()->constrained()->nullOnDelete();
        $table->foreignId('course_id')->constrained()->cascadeOnDelete();
        $table->string('student_name');
        $table->date('date_of_birth');
        $table->enum('gender', ['male', 'female']);
        $table->string('b_form_or_cnic')->nullable();
        $table->string('guardian_name');
        $table->string('guardian_cnic');
        $table->string('phone');
        $table->string('whatsapp')->nullable();
        $table->text('address');
        $table->date('enrolled_at');
        $table->enum('status', ['active', 'graduated', 'withdrawn'])->default('active');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
