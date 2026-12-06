<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('observation_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('observatory_id')
                  ->constrained('observatories')
                  ->cascadeOnDelete();
            $table->foreignId('observation_request_id')
                  ->constrained('observation_requests')
                  ->cascadeOnDelete();
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->string('previous_status')->nullable();
            $table->string('new_status');
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index(['observatory_id', 'observation_request_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('observation_audit_logs');
    }
};