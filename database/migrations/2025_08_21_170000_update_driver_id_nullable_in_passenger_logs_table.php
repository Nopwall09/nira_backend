<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('passenger_logs', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['driver_id']);
            // Make driver_id nullable
            $table->foreignId('driver_id')->nullable()->change();
            // Add foreign key with set null on delete
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('passenger_logs', function (Blueprint $table) {
            $table->dropForeign(['driver_id']);
            $table->foreignId('driver_id')->nullable(false)->change();
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
        });
    }
};
