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
        Schema::create('ticket_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // New, Open, Assigned, In Progress, Pending User, Pending Vendor, Escalated, Resolved, Closed, Cancelled
            $table->string('color')->default('#6c757d');
            $table->string('icon')->nullable();
            $table->boolean('is_open')->default(true); // Is this an open status?
            $table->boolean('is_resolved')->default(false); // Is this a resolved status?
            $table->boolean('is_closed')->default(false); // Is this a closed status?
            $table->boolean('is_default')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_statuses');
    }
};
