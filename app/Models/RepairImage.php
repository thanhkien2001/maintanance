<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RepairImage extends Model {
    protected $fillable = ['ticket_id', 'image_path', 'type'];
}
