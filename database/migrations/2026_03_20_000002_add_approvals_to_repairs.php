<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Duyệt linh kiện
        Schema::table('repair_details', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('note');
            $table->foreignId('approved_by')->nullable()->constrained('users')->after('is_approved');
        });

        // Duyệt báo giá của Manager (trước khi gửi cho khách)
        Schema::table('repair_tickets', function (Blueprint $table) {
            $table->boolean('is_manager_approved')->default(false)->after('is_confirmed');
            $table->foreignId('manager_id')->nullable()->constrained('users')->after('is_manager_approved');
            $table->integer('sla_hours')->default(48)->after('manager_id'); // SLA mặc định: 48h
        });
    }

    public function down(): void
    {
        Schema::table('repair_details', function (Blueprint $table) {
            $table->dropColumn(['is_approved', 'approved_by']);
        });
        Schema::table('repair_tickets', function (Blueprint $table) {
            $table->dropColumn(['is_manager_approved', 'manager_id', 'sla_hours']);
        });
    }
};
