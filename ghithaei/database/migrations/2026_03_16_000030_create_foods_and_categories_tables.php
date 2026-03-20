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
        Schema::create('food_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('category_id')->constrained('food_categories')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('glycemic_index')->nullable();
            $table->unsignedSmallInteger('sodium_level')->nullable();
            $table->boolean('is_allowed_diabetes')->default(true);
            $table->boolean('is_allowed_pressure')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foods');
        Schema::dropIfExists('food_categories');
    }
};

