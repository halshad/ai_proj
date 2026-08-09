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
        Schema::create('asset_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            
            // Action Details
            $table->string('action_type'); // status_change, assignment, checkin, checkout, transfer, repair, audit, etc.
            $table->text('description')->nullable();
            
            // Old and New Values (JSON for flexibility)
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            
            // Related Entities
            $table->foreignId('from_employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->foreignId('to_employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->foreignId('from_location_id')->nullable()->constrained('locations')->onDelete('set null');
            $table->foreignId('to_location_id')->nullable()->constrained('locations')->onDelete('set null');
            $table->foreignId('ticket_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('maintenance_id')->nullable()->constrained()->onDelete('set null');
            
            // Metadata
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['asset_id', 'created_at']);
            $table->index(['action_type']);
            $table->index(['user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_history');
    }
};
