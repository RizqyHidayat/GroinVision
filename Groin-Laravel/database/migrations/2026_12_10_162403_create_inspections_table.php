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
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->string('location_name')->nullable();
            $table->string('image_path');
            $table->string('status', 30); // PERLU PERBAIKAN | BAIK | TIDAK TERDETEKSI
            $table->unsignedInteger('damaged_count')->default(0);
            $table->unsignedInteger('intact_count')->default(0);
            $table->float('inference_ms')->default(0);
            $table->unsignedInteger('image_width')->default(0);
            $table->unsignedInteger('image_height')->default(0);
            $table->json('detections')->nullable();
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
