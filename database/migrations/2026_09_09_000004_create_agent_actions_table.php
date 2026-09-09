<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->nullable()->constrained('reports')->cascadeOnDelete();
            $table->string('agent', 50)->default('hermes');
            $table->string('action');
            $table->text('input')->nullable();
            $table->text('output')->nullable();
            $table->enum('status', ['started', 'success', 'failed'])->default('started');
            $table->integer('processing_time_ms')->nullable();
            $table->timestamps();

            $table->index(['report_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_actions');
    }
};
