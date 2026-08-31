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
        Schema::create('aspirations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('respondent_id')->constrained()->cascadeOnDelete();
            $table->json('civil_rights')->nullable();
            $table->json('child_participation')->nullable();
            $table->json('family_environment')->nullable();
            $table->json('early_marriage_prevention')->nullable();
            $table->json('child_friendly_public_space')->nullable();
            $table->json('health_and_welfare')->nullable();
            $table->json('education_and_culture')->nullable();
            $table->json('special_protection')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirations');
    }
};
