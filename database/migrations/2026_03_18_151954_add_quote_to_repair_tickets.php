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
        Schema::table('repair_tickets', function (Blueprint $table) {
            $table->decimal('quote_price', 15, 2)->default(0)->after('total_price');
            $table->boolean('is_confirmed')->default(false)->after('quote_price');
            $table->text('confirmation_note')->nullable()->after('is_confirmed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('repair_tickets', function (Blueprint $table) {
            $table->dropColumn(['quote_price', 'is_confirmed', 'confirmation_note']);
        });
    }
};
