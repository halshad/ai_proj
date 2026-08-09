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
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('assigned_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('location_id')->nullable()->constrained()->onDelete('set null');
            
            // Assignment Details
            $table->date('assigned_date');
            $table->date('expected_return_date')->nullable();
            $table->date('returned_date')->nullable();
            $table->enum('assignment_type', ['checkout', 'transfer', 'loan'])->default('checkout');
            
            // Condition Tracking
            $table->string('condition_at_assignment')->default('good');
            $table->string('condition_at_return')->nullable();
            
            // Documentation
            $table->text('notes')->nullable();
            $table->text('acceptance_terms')->nullable();
            $table->string('signature_path')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['asset_id', 'assigned_date']);
            $table->index(['employee_id', 'assigned_date']);
            $table->index(['assignment_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};
