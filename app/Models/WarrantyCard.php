<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Loggable;

class WarrantyCard extends Model
{
    use Loggable;

    protected $fillable = [
        'card_code', 'customer_id', 'device_id', 'received_by', 'technician_id',
        'purchase_date', 'warranty_start', 'warranty_end', 'warranty_source',
        'customer_complaint', 'technician_note', 'status', 'resolution',
        'is_covered', 'qr_code', 'received_date', 'finish_date',
    ];

    protected $casts = [
        'purchase_date'   => 'date',
        'warranty_start'  => 'date',
        'warranty_end'    => 'date',
        'received_date'   => 'datetime',
        'finish_date'     => 'datetime',
        'is_covered'      => 'boolean',
    ];

    // Statuses
    public const STATUSES = [
        'Mới tiếp nhận',
        'Đang kiểm tra',
        'Đang sửa BH',
        'Chờ linh kiện',
        'Hoàn thành',
        'Đã trả khách',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /**
     * Kiểm tra phiếu còn hạn bảo hành không (tính theo ngày hôm nay)
     */
    public function isWarrantyValid(): bool
    {
        return $this->warranty_end >= now()->toDateString();
    }

    /**
     * Số ngày còn lại của bảo hành
     */
    public function daysRemaining(): int
    {
        return max(0, now()->diffInDays($this->warranty_end, false));
    }
}
