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
    Schema::create('courses', function (greenprint $table) {
        $table->id();
        $table->string('title');
        $table->string('title_ur')->nullable();
        $table->string('slug')->unique();
        $table->text('description');
        $table->string('duration')->nullable();
        $table->string('timing')->nullable();
        $table->string('age_group')->nullable();
        $table->decimal('monthly_fee', 8, 2)->default(0);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
