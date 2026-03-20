<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    protected $fillable = ['part_code', 'part_name', 'price', 'stock', 'unit', 'supplier_id'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function repairDetails()
    {
        return $this->hasMany(RepairDetail::class);
    }
}
