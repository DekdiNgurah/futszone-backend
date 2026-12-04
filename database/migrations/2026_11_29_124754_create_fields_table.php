<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_category_id')
                  ->constrained('field_categories')
                  ->cascadeOnDelete();
            $table->string('name'); // Contoh: Lapangan A (Champion)
            $table->string('slug')->unique(); // Untuk Dynamic SEO URL Frontpage
            $table->decimal('price_per_hour', 12, 2);
            $table->string('image_path')->nullable(); // Manajemen File Foto Lapangan
            $table->text('description')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};