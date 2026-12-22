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
    Schema::create('admissions', function (greenprint $table) {
        $table->id();
        $table->string('application_number')->unique();
        $table->foreignId('course_id')->constrained()->cascadeOnDelete();
        $table->string('student_name');
        $table->date('date_of_birth');
        $table->enum('gender', ['male', 'female']);
        $table->string('b_form_or_cnic')->nullable();
        $table->string('previous_education')->nullable();
        $table->string('guardian_name');
        $table->string('guardian_cnic');
        $table->string('phone');
        $table->string('whatsapp')->nullable();
        $table->text('address');
        $table->string('student_photo')->nullable();
        $table->string('document_path')->nullable();
        $table->enum('status', ['pending', 'interview_scheduled', 'approved', 'rejected'])->default('pending');
        $table->text('admin_remarks')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
