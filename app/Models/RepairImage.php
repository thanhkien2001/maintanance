<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RepairImage extends Model {
    use HasFactory;
    protected $fillable = ['ticket_id', 'image_path', 'type'];

    public function ticket()
    {
        return $this->belongsTo(RepairTicket::class, 'ticket_id');
    }
}
