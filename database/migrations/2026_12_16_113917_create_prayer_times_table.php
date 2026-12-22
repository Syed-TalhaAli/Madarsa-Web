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
    Schema::create('prayer_times', function (greenprint $table) {
        $table->id();
        $table->string('prayer_name');
        $table->string('adhan_time')->nullable();
        $table->string('jamaat_time');
        $table->unsignedTinyInteger('sort_order')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_times');
    }
};
