<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Device extends Model {
    protected $fillable = ['serial_number', 'model', 'brand', 'category_id', 'customer_id', 'buy_date', 'warranty_end'];
    public function category() {
        return $this->belongsTo(DeviceCategory::class, 'category_id');
    }
    public function customer() {
        return $this->belongsTo(Customer::class);
    }
}
