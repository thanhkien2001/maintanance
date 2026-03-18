<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RepairDetail extends Model {
    protected $fillable = ['ticket_id', 'part_id', 'quantity', 'price_at_time', 'note'];
}
