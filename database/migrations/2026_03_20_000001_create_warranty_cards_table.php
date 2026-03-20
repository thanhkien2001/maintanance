<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranty_cards', function (Blueprint $table) {
            $table->id();
            $table->string('card_code')->unique(); // Mã phiếu bảo hành: WC-XXXXXX
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('device_id')->constrained('devices');
            $table->foreignId('received_by')->constrained('users'); // Nhân viên tiếp nhận
            $table->foreignId('technician_id')->nullable()->constrained('users'); // KT viên xử lý
            $table->date('purchase_date')->nullable();           // Ngày mua
            $table->date('warranty_start');                      // Ngày bắt đầu BH
            $table->date('warranty_end');                        // Ngày hết hạn BH
            $table->string('warranty_source')->default('purchase_date'); // purchase_date | policy | manual
            $table->text('customer_complaint')->nullable();       // Mô tả lỗi do KH phản ánh
            $table->text('technician_note')->nullable();          // Ghi chú kỹ thuật viên
            $table->string('status')->default('Mới tiếp nhận');
            // Status flow: Mới tiếp nhận → Đang kiểm tra → Đang sửa BH → Hoàn thành → Đã trả khách
            $table->string('resolution')->nullable();             // Kết quả xử lý
            $table->boolean('is_covered')->default(true);         // Còn trong bảo hành
            $table->text('qr_code')->nullable();                  // QR code data
            $table->timestamp('received_date')->useCurrent();
            $table->timestamp('finish_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranty_cards');
    }
};
