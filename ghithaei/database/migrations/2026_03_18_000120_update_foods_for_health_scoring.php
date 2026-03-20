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
        Schema::table('foods', function (Blueprint $table) {
            $table->unsignedTinyInteger('health_score')->default(0)->after('is_allowed_pressure');
            $table->string('sugar_impact')->nullable()->after('health_score');
            $table->string('pressure_impact')->nullable()->after('sugar_impact');
            $table->text('recommended_for')->nullable()->after('pressure_impact');
            $table->text('avoid_for')->nullable()->after('recommended_for');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            $table->dropColumn([
                'health_score',
                'sugar_impact',
                'pressure_impact',
                'recommended_for',
                'avoid_for',
            ]);
        });
    }
};

