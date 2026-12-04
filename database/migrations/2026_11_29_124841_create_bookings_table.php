<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique(); // Contoh: FTS-20261129-001
            $table->foreignId('field_id')->constrained('fields')->cascadeOnDelete();
            
            // Data pemesan tanpa akun
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('team_name')->nullable();
            
            // Waktu sewa
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('duration_hours');
            $table->decimal('total_price', 12, 2);
            
            // Status tiket & validasi staff/admin
            $table->enum('status', ['pending', 'confirmed', 'rejected', 'checked_in'])
                  ->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            
            // Relasi ke staff/super_admin yang memverifikasi
            $table->foreignId('verified_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
                  
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};