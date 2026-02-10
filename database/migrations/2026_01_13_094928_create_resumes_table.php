<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('father_name');
            $table->foreignId('gender_id')->constrained('genders');
            $table->string('username', 10);
            $table->string('phone', 11);
            $table->foreignId('resident_city_id')->constrained('cities');
            $table->foreignId('birth_city_id')->constrained('cities');
            $table->date('birth_date');
            $table->text('address');
            $table->string('zipcode', 10);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resumes');
    }
};
