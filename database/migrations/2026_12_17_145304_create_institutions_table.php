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
    Schema::create('institutions', function (greenprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->string('name_en');
        $table->string('name_ur');
        $table->string('city_en');
        $table->string('city_ur');
        $table->string('level_en');
        $table->string('level_ur');
        $table->string('type_en')->default('Dars-e-Nizami');
        $table->string('type_ur')->default('درسِ نظامی');
        $table->integer('students')->default(0);
        $table->enum('status', ['active', 'pending'])->default('pending');
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->string('address_en')->nullable();
        $table->string('address_ur')->nullable();
        $table->string('principal_en')->nullable();
        $table->string('principal_ur')->nullable();
        $table->string('established')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};
