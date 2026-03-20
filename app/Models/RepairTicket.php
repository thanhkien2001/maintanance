<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Loggable;

class RepairTicket extends Model {
    use Loggable;
    protected $fillable = ['ticket_code', 'customer_id', 'device_id', 'technician_id', 'description', 'status', 'total_price', 'quote_price', 'is_confirmed', 'is_manager_approved', 'manager_id', 'confirmation_note', 'qr_code', 'received_date', 'finish_date', 'sla_hours', 'rating', 'feedback_note', 'customer_note'];
    protected $casts = [
        'received_date' => 'datetime',
        'finish_date' => 'datetime',
        'total_price' => 'decimal:2',
    ];
    public function customer() {
        return $this->belongsTo(Customer::class);
    }
    public function device() {
        return $this->belongsTo(Device::class);
    }
    public function technician() {
        return $this->belongsTo(User::class, 'technician_id');
    }
    public function details() {
        return $this->hasMany(RepairDetail::class, 'ticket_id');
    }
    public function images() {
        return $this->hasMany(RepairImage::class, 'ticket_id');
    }
}
