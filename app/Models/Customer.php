<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Loggable;

class Customer extends Model
{
    use HasFactory, Loggable;
    protected $fillable = ['name', 'phone', 'email', 'address'];
}
