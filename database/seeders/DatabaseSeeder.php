<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Roles
        $roles = [
            ['role_name' => 'Admin'],
            ['role_name' => 'Quản lý'],
            ['role_name' => 'Kỹ thuật viên'],
            ['role_name' => 'Nhân viên tiếp nhận'],
            ['role_name' => 'Khách hàng'],
        ];
        foreach ($roles as $role) {
            \App\Models\Role::create($role);
        }

        // 2. Users
        // Create specific users first
        $adminRole = \App\Models\Role::where('role_name', 'Admin')->first();
        $managerRole = \App\Models\Role::where('role_name', 'Quản lý')->first();
        $techRole = \App\Models\Role::where('role_name', 'Kỹ thuật viên')->first();

        User::create([
            'name' => 'Admin System',
            'email' => 'admin@almus.tech',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'phone' => '0901234567',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Manager One',
            'email' => 'manager@almus.tech',
            'password' => Hash::make('password'),
            'role_id' => $managerRole->id,
            'phone' => '0901234568',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Technician One',
            'email' => 'tech@almus.tech',
            'password' => Hash::make('password'),
            'role_id' => $techRole->id,
            'phone' => '0901234569',
            'status' => 'active',
        ]);

        // Then create additional sample users
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\User::create([
                'name' => "Nhân viên $i",
                'email' => "staff$i@almus.com",
                'password' => Hash::make('password'), // Changed to Hash::make for consistency
                'role_id' => ($i % 3) + 1,
                'phone' => '090123456' . $i,
                'status' => 'active',
            ]);
        }

        // 3. Customers
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\Customer::create([
                'name' => "Khách hàng $i",
                'phone' => '098765432' . $i,
                'email' => "customer$i@gmail.com",
                'address' => "$i Đường ABC, Quận XYZ, TP.HCM",
            ]);
        }

        // 4. Device Categories
        $categories = ['Laptop', 'Máy tính bàn', 'Máy in', 'Camera', 'UPS', 'Server'];
        foreach ($categories as $cat) {
            \App\Models\DeviceCategory::create(['category_name' => $cat]);
        }

        // 5. Parts
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\Part::create([
                'part_code' => "PART-00$i",
                'part_name' => "Linh kiện $i",
                'price' => rand(100, 5000) * 1000,
                'stock' => rand(10, 50),
                'unit' => 'Cái',
            ]);
        }

        // 6. Devices
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\Device::create([
                'serial_number' => "SER-XYZ-$i",
                'model' => "Model-${i}00",
                'brand' => ['Dell', 'HP', 'Asus', 'Canon'][rand(0, 3)],
                'category_id' => rand(1, 6),
                'customer_id' => rand(1, 10),
                'buy_date' => now()->subMonths(rand(6, 24)),
                'warranty_end' => now()->addMonths(rand(6, 12)),
            ]);
        }

        // 7. Repair Tickets
        $statuses = ['Mới tiếp nhận', 'Đang kiểm tra', 'Đang sửa', 'Chờ linh kiện', 'Hoàn thành', 'Đã trả khách'];
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\RepairTicket::create([
                'ticket_code' => "ALMUS-" . str_pad($i, 4, '0', STR_PAD_LEFT),
                'customer_id' => rand(1, 10),
                'device_id' => $i,
                'technician_id' => rand(1, 10),
                'description' => "Lỗi thiết bị số $i",
                'status' => $statuses[rand(0, 5)],
                'total_price' => 0,
                'received_date' => now()->subDays(rand(1, 5)),
            ]);
        }
    }
}
