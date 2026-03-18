<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $blueprint->string('action'); // e.g., 'Tạo phiếu', 'Cập nhật kho'
            $blueprint->string('model_type')->nullable(); // e.g., 'RepairTicket'
            $blueprint->unsignedBigInteger('model_id')->nullable();
            $blueprint->text('description')->nullable();
            $blueprint->json('data')->nullable(); // To store old/new values
            $blueprint->string('ip_address')->nullable();
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
