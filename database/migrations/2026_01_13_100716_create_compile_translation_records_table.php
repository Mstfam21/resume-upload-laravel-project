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
        Schema::create('compile_translation_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_id')->constrained("resumes");
            $table->string('lecture_name');
            $table->foreignId('lecture_type_id')->constrained('lecture_types');
            $table->integer('publish_year');
            $table->string('publisher');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compile_translation_records');
    }
};
