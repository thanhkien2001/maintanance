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
        Schema::create('repair_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('device_id')->constrained('devices');
            $table->foreignId('technician_id')->nullable()->constrained('users');
            $table->text('description')->nullable();
            $table->string('status')->default('Mới tiếp nhận');
            $table->decimal('total_price', 15, 2)->default(0);
            $table->text('qr_code')->nullable();
            $table->timestamp('received_date')->useCurrent();
            $table->timestamp('finish_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repair_tickets');
    }
};
