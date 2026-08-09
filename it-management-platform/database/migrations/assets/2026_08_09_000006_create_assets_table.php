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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            
            // Basic Info
            $table->string('asset_tag')->unique();
            $table->string('serial_number')->nullable();
            $table->foreignId('model_id')->nullable()->constrained('asset_models')->onDelete('set null');
            $table->foreignId('category_id')->nullable()->constrained('asset_categories')->onDelete('set null');
            $table->foreignId('status_id')->default(1)->constrained('asset_statuses')->onDelete('restrict');
            
            // Assignment
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('department_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('location_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('assigned_to_id')->nullable()->constrained('employees')->onDelete('set null');
            
            // Supplier & Purchase Info
            $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('manufacturer_id')->nullable()->constrained()->onDelete('set null');
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_cost', 12, 2)->nullable();
            $table->string('invoice_number')->nullable();
            $table->date('warranty_start')->nullable();
            $table->date('warranty_end')->nullable();
            $table->integer('warranty_months')->nullable();
            
            // Asset Details
            $table->string('condition')->default('good'); // new, good, fair, poor, bad
            $table->text('notes')->nullable();
            $table->integer('expected_life')->nullable()->comment('Expected life in months');
            $table->date('next_audit_date')->nullable();
            
            // QR/Barcode
            $table->string('qr_code_path')->nullable();
            $table->string('barcode_path')->nullable();
            
            // Financial
            $table->decimal('current_value', 12, 2)->nullable();
            $table->string('cost_center')->nullable();
            
            // Health Score (for Asset Intelligence)
            $table->integer('health_score')->default(100)->comment('0-100');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['asset_tag']);
            $table->index(['serial_number']);
            $table->index(['company_id', 'is_active']);
            $table->index(['assigned_to_id', 'is_active']);
            $table->index(['status_id', 'is_active']);
            $table->index(['warranty_end']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
