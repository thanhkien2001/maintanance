<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLog extends Model
{
    protected $fillable = [
        'part_id', 'user_id', 'old_stock', 'new_stock', 
        'change_amount', 'type', 'reason', 'ticket_id'
    ];

    public function part()
    {
        return $this->belongsTo(Part::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticket()
    {
        return $this->belongsTo(RepairTicket::class, 'ticket_id');
    }
}
