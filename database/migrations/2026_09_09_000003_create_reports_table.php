<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            
            // Citizen Info
            $table->string('citizen_name');
            $table->string('citizen_phone', 30)->nullable();
            
            // Complaint details
            $table->text('description');
            $table->text('masked_description')->nullable();
            
            // AI Analysis & Safety Classification
            $table->foreignId('category_id')->nullable()->constrained('complaint_categories')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            
            $table->string('location')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            
            $table->text('ai_summary')->nullable();
            $table->text('ai_recommendation')->nullable();
            $table->decimal('ai_confidence', 5, 2)->nullable();
            $table->text('ai_reason')->nullable();
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])->default('medium');
            
            $table->boolean('is_emergency')->default(false);
            $table->boolean('needs_clarification')->default(false);
            $table->text('clarification_question')->nullable();
            
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', [
                'new',
                'verified',
                'assigned',
                'in_progress',
                'resolved',
                'rejected',
                'closed'
            ])->default('new');
            
            $table->enum('privacy_level', ['public', 'internal', 'restricted'])->default('public');
            
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->index(['status']);
            $table->index(['priority']);
            $table->index(['department_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
