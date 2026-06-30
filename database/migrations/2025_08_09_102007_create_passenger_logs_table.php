<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passenger_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade');
            $table->foreignId('fleet_id')->constrained('fleets')->onDelete('cascade');
            $table->date('date')->index(); // Menambahkan index untuk pencarian tanggal yang lebih cepat
            $table->integer('count');
            $table->enum('type', ['student', 'general']);
            $table->foreignId('school_id')->nullable()->constrained('schools')->onDelete('set null');
            $table->decimal('location_lat', 10, 7)->nullable();
            $table->decimal('location_long', 10, 7)->nullable();
            $table->string('location_name')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            });
        }
        
        
        public function down(): void
        {
            Schema::dropIfExists('passenger_logs');
        }
        
        
        };