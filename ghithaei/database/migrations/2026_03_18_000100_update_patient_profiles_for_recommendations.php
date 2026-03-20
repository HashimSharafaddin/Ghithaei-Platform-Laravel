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
        Schema::table('patient_profiles', function (Blueprint $table) {
            $table->string('activity_level')->nullable()->after('diagnosis_date');
            $table->text('food_preferences')->nullable()->after('activity_level');
            $table->text('allergies')->nullable()->after('food_preferences');
            $table->text('medications')->nullable()->after('allergies');

            $table->decimal('target_sugar_min', 6, 2)->nullable()->after('medications');
            $table->decimal('target_sugar_max', 6, 2)->nullable()->after('target_sugar_min');

            $table->unsignedSmallInteger('target_pressure_systolic_min')->nullable()->after('target_sugar_max');
            $table->unsignedSmallInteger('target_pressure_systolic_max')->nullable()->after('target_pressure_systolic_min');
            $table->unsignedSmallInteger('target_pressure_diastolic_min')->nullable()->after('target_pressure_systolic_max');
            $table->unsignedSmallInteger('target_pressure_diastolic_max')->nullable()->after('target_pressure_diastolic_min');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'activity_level',
                'food_preferences',
                'allergies',
                'medications',
                'target_sugar_min',
                'target_sugar_max',
                'target_pressure_systolic_min',
                'target_pressure_systolic_max',
                'target_pressure_diastolic_min',
                'target_pressure_diastolic_max',
            ]);
        });
    }
};

