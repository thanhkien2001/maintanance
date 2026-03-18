<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DeviceCategory extends Model {
    protected $table = 'device_categories';
    protected $fillable = ['category_name'];
    public function devices() {
        return $this->hasMany(Device::class, 'category_id');
    }
}
