<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained('opportunities')->cascadeOnDelete();
            $table->decimal('acceptance_rate', 5, 2)->nullable();
            $table->decimal('avg_gpa', 3, 2)->nullable();
            $table->text('common_essay_prompts')->nullable(); // extra columns based on description
            $table->text('interview_experiences')->nullable(); // extra columns based on description
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
