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
        Schema::create('education_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained("resumes");
            $table->foreignId('education_level_id')->constrained('education_levels');
            $table->foreignId('education_group_id')->constrained('education_groups');
            $table->foreignId('education_major_id')->constrained('education_majors');
            $table->foreignId('university_type_id')->constrained('university_types');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('education_records');
    }
};
