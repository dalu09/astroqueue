<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('telescopes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('observatory_id')
                  ->constrained('observatories')
                  ->cascadeOnDelete();
            $table->string('name');
            $table->string('code')->unique(); // Ej: ANDES-RC16
            $table->unsignedInteger('aperture_mm');
            $table->unsignedInteger('focal_length_mm');
            $table->decimal('min_elevation_deg', 5, 2)->default(25.00);
            $table->json('available_filters')->nullable(); // ["L", "R", "G", "B", "Ha", "OIII"]
            $table->string('status')->default('online'); // online, maintenance, weather_hold
            $table->timestamps();

            $table->index(['observatory_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telescopes');
    }
};