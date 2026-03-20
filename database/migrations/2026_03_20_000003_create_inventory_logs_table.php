<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->constrained('parts')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->integer('old_stock');
            $table->integer('new_stock');
            $table->integer('change_amount');
            $table->string('type'); // 'import', 'export', 'adjustment'
            $table->string('reason')->nullable();
            $table->foreignId('ticket_id')->nullable()->constrained('repair_tickets')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_logs');
    }
};
