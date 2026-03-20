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
        Schema::table('tips', function (Blueprint $table) {
            $table->decimal('min_pressure_systolic', 6, 2)->nullable()->after('max_sugar');
            $table->decimal('max_pressure_systolic', 6, 2)->nullable()->after('min_pressure_systolic');
            $table->decimal('min_pressure_diastolic', 6, 2)->nullable()->after('max_pressure_systolic');
            $table->decimal('max_pressure_diastolic', 6, 2)->nullable()->after('min_pressure_diastolic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tips', function (Blueprint $table) {
            $table->dropColumn([
                'min_pressure_systolic',
                'max_pressure_systolic',
                'min_pressure_diastolic',
                'max_pressure_diastolic',
            ]);
        });
    }
};
