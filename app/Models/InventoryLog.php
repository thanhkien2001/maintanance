<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InventoryLog extends Model {
    protected $fillable = ['part_id', 'user_id', 'quantity', 'type', 'reason'];
}
