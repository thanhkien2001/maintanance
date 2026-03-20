<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RepairDetail extends Model {
    use HasFactory;
    protected $fillable = ['ticket_id', 'part_id', 'quantity', 'price_at_time', 'note', 'is_approved', 'approved_by'];

    public function part()
    {
        return $this->belongsTo(Part::class);
    }

    public function ticket()
    {
        return $this->belongsTo(RepairTicket::class, 'ticket_id');
    }
}
