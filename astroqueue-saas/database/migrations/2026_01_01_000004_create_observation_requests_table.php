<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('observation_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('observatory_id')
                  ->constrained('observatories')
                  ->cascadeOnDelete();
            $table->foreignId('telescope_id')
                  ->constrained('telescopes')
                  ->cascadeOnDelete();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Datos astronómicos del objetivo
            $table->string('target_name'); // Ej: NGC 3372 (Eta Carinae Nebula)
            $table->decimal('ra_deg', 9, 6);  // Ascensión Recta en grados [0, 360)
            $table->decimal('dec_deg', 9, 6); // Declinación en grados [-90, +90]
            $table->string('filter', 10)->default('L');
            $table->unsignedInteger('exposure_sec');
            $table->unsignedSmallInteger('subframes_count')->default(1);

            // Logística y programación
            $table->unsignedTinyInteger('priority')->default(3); // 1 (Urgente) a 5 (Baja)
            $table->timestamp('scheduled_start')->nullable();
            $table->timestamp('scheduled_end')->nullable();
            $table->decimal('calculated_max_elevation_deg', 5, 2)->nullable();
            $table->string('status')->default('queued'); // draft, queued, scheduled, capturing, completed, aborted
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['observatory_id', 'status']);
            $table->index(['telescope_id', 'scheduled_start', 'scheduled_end'], 'idx_telescope_schedule_window');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('observation_requests');
    }
};