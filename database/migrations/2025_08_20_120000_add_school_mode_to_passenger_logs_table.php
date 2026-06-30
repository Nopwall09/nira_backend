<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('passenger_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('passenger_logs', 'school_mode')) {
                $table->enum('school_mode', ['depart', 'return'])->nullable()->after('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('passenger_logs', function (Blueprint $table) {
            if (Schema::hasColumn('passenger_logs', 'school_mode')) {
                $table->dropColumn('school_mode');
            }
        });
    }
};
