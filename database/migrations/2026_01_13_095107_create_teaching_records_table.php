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
        Schema::create('teaching_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained("resumes");
            $table->string('course_name');
            $table->date('started_at');
            $table->date('ended_at');
            $table->integer('duration');
            $table->foreignId('teaching_level_id')->constrained('teaching_levels');
            $table->foreignId('presenter_type_id')->constrained('presenter_types');
            $table->string('presenter_name');
            $table->foreignId('teaching_city_id')->constrained('cities');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teaching_records');
    }
};
