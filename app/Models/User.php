<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Traits\Loggable;

class User extends Authenticatable {
    use HasFactory, Notifiable, Loggable;
    protected $fillable = ['name', 'email', 'password', 'role_id', 'phone', 'status'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed'];

    public function role() {
        return $this->belongsTo(Role::class);
    }

    public function repairTickets() {
        return $this->hasMany(RepairTicket::class, 'technician_id');
    }

    public function isAdmin() {
        return $this->role && $this->role->role_name === 'Admin';
    }

    public function isManager() {
        return $this->role && $this->role->role_name === 'Quản lý';
    }

    public function isTechnician() {
        return $this->role && $this->role->role_name === 'Kỹ thuật viên';
    }
}
