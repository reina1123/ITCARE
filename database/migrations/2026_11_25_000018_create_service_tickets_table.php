<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            $table->foreignId('customer_id')->constrained('users');
            $table->foreignId('store_id')->constrained();
            $table->foreignId('service_booking_id')->nullable()->constrained('service_bookings')->nullOnDelete();
            $table->foreignId('warranty_claim_id')->nullable()->constrained('warranty_claims')->nullOnDelete();
            $table->foreignId('product_unit_id')->nullable()->constrained('product_units')->nullOnDelete();
            $table->string('device_name', 200)->nullable();
            $table->enum('source', ['paid', 'warranty'])->default('paid');
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('initial_condition')->nullable();
            $table->decimal('estimated_cost', 12, 2)->nullable();
            $table->integer('estimated_days')->nullable();
            $table->enum('customer_approval', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status', ['received', 'diagnosing', 'waiting_approval', 'repairing', 'ready_pickup', 'completed', 'cancelled'])->default('received');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_tickets');
    }
};
