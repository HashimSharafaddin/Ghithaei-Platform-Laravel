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
        Schema::table('health_readings', function (Blueprint $table) {
            $table->string('status')->nullable()->after('reading_time');
            $table->string('sugar_status')->nullable()->after('status');
            $table->string('pressure_status')->nullable()->after('sugar_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('health_readings', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'sugar_status',
                'pressure_status',
            ]);
        });
    }
};

