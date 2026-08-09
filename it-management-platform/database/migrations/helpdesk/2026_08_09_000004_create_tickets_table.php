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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            
            // Ticket Numbering
            $table->string('ticket_number')->unique();
            
            // Basic Info
            $table->string('title');
            $table->text('description');
            
            // Requester Info
            $table->foreignId('requester_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('location_id')->nullable()->constrained()->onDelete('set null');
            
            // Categorization
            $table->foreignId('category_id')->nullable()->constrained('ticket_categories')->onDelete('set null');
            $table->foreignId('subcategory_id')->nullable()->constrained('ticket_categories')->onDelete('set null');
            $table->foreignId('priority_id')->default(2)->constrained('ticket_priorities')->onDelete('restrict');
            $table->foreignId('status_id')->default(1)->constrained('ticket_statuses')->onDelete('restrict');
            
            // Assignment
            $table->foreignId('assigned_to_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('assigned_by_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Related Entities
            $table->foreignId('asset_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('maintenance_id')->nullable()->constrained()->onDelete('set null');
            
            // SLA Tracking
            $table->timestamp('sla_due_at')->nullable();
            $table->timestamp('first_response_at')->nullable();
            $table->boolean('sla_breached')->default(false);
            
            // Resolution
            $table->text('resolution')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('closed_at')->nullable();
            $table->foreignId('closed_by_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for performance
            $table->index(['ticket_number']);
            $table->index(['requester_id', 'created_at']);
            $table->index(['assigned_to_id', 'status_id']);
            $table->index(['status_id', 'priority_id']);
            $table->index(['company_id', 'created_at']);
            $table->index(['asset_id']);
            $table->index(['sla_due_at']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
