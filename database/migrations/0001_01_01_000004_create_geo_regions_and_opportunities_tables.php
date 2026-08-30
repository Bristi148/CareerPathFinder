<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('geo_regions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('geo_region_id')->nullable()->constrained('geo_regions')->nullOnDelete();
            $table->string('title');
            $table->string('type', 100);
            $table->string('country', 100)->nullable();
            $table->decimal('funding_amount', 10, 2)->nullable();
            $table->date('deadline')->nullable();
            $table->decimal('min_gpa', 3, 2)->nullable();
            $table->string('required_field')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
        Schema::dropIfExists('geo_regions');
    }
};
