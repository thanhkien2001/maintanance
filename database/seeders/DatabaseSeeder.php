<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Customer;
use App\Models\DeviceCategory;
use App\Models\Part;
use App\Models\Device;
use App\Models\RepairTicket;
use App\Models\WarrantyCard;
use App\Models\Supplier;
use App\Models\InventoryLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks for clean seed
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate tables to ensure fresh start
        DB::table('inventory_logs')->truncate();
        DB::table('repair_details')->truncate();
        DB::table('repair_tickets')->truncate();
        DB::table('warranty_cards')->truncate();
        DB::table('devices')->truncate();
        DB::table('parts')->truncate();
        DB::table('suppliers')->truncate();
        DB::table('device_categories')->truncate();
        DB::table('customers')->truncate();
        DB::table('users')->truncate();
        DB::table('roles')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Roles
        $roleNames = ['Admin', 'Quản lý', 'Kỹ thuật viên', 'Nhân viên tiếp nhận', 'Khách hàng'];
        foreach ($roleNames as $name) {
            Role::create(['role_name' => $name]);
        }

        $adminRole = Role::where('role_name', 'Admin')->first();
        $managerRole = Role::where('role_name', 'Quản lý')->first();
        $techRole = Role::where('role_name', 'Kỹ thuật viên')->first();
        $receptionRole = Role::where('role_name', 'Nhân viên tiếp nhận')->first();

        // 2. Users
        User::create([
            'name' => 'Admin Almus',
            'email' => 'admin@almus.tech',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'phone' => '0901234567',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Manager Duy',
            'email' => 'manager@almus.tech',
            'password' => Hash::make('password'),
            'role_id' => $managerRole->id,
            'phone' => '0901234568',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Tech Nguyễn',
            'email' => 'tech@almus.tech',
            'password' => Hash::make('password'),
            'role_id' => $techRole->id,
            'phone' => '0901234569',
            'status' => 'active',
        ]);

        User::create([
            'name' => 'Reception Lan',
            'email' => 'reception@almus.tech',
            'password' => Hash::make('password'),
            'role_id' => $receptionRole->id,
            'phone' => '0901234570',
            'status' => 'active',
        ]);

        // 3. Customers
        for ($i = 1; $i <= 10; $i++) {
            Customer::create([
                'name' => "Khách hàng $i",
                'phone' => '098765432' . ($i-1),
                'email' => "customer$i@example.com",
                'address' => "$i Đường Lê Lợi, Quận 1, TP.HCM",
            ]);
        }

        // 4. Suppliers
        $supplierData = [
            ['name' => 'Phong Vũ Computer', 'contact_person' => 'Mr. Phong', 'phone' => '19006067'],
            ['name' => 'FPT Trading', 'contact_person' => 'Ms. Thủy', 'phone' => '028123456'],
            ['name' => 'Viễn Sơn', 'contact_person' => 'Mr. Sơn', 'phone' => '028987654'],
        ];
        foreach ($supplierData as $s) {
            Supplier::create($s);
        }

        // 5. Device Categories
        $categories = ['Laptop', 'PC Desktop', 'Monitor', 'Printer', 'UPS', 'Server'];
        foreach ($categories as $cat) {
            DeviceCategory::create(['category_name' => $cat]);
        }

        // 6. Parts
        $partsData = [
            ['part_code' => 'SSD-512', 'part_name' => 'Ổ cứng SSD 512GB Samsung', 'price' => 1250000, 'stock' => 20, 'unit' => 'Cái', 'supplier_id' => 1],
            ['part_code' => 'RAM-8GB', 'part_name' => 'RAM DDR4 8GB Kingston', 'price' => 850000, 'stock' => 30, 'unit' => 'Thanh', 'supplier_id' => 2],
            ['part_code' => 'BAT-L550', 'part_name' => 'Pin Laptop Dell L550', 'price' => 950000, 'stock' => 15, 'unit' => 'Quả', 'supplier_id' => 3],
            ['part_code' => 'MN-24F', 'part_name' => 'Màn hình 24 inch Full HD', 'price' => 3500000, 'stock' => 5, 'unit' => 'Bộ', 'supplier_id' => 1],
        ];
        foreach ($partsData as $p) {
            $part = Part::create($p);
            // Log initial stock
            InventoryLog::create([
                'part_id' => $part->id,
                'user_id' => 1,
                'old_stock' => 0,
                'new_stock' => $part->stock,
                'change_amount' => $part->stock,
                'type' => 'import',
                'reason' => 'Khởi tạo dữ liệu mẫu'
            ]);
        }

        // 7. Devices
        for ($i = 1; $i <= 10; $i++) {
            Device::create([
                'serial_number' => "ALM-" . rand(1000, 9999) . "-XYZ",
                'model' => ['Latitude 5400', 'ThinkPad X1', 'Macbook Pro', 'HP ProBook'][rand(0, 3)],
                'brand' => ['Dell', 'Lenovo', 'Apple', 'HP'][rand(0, 3)],
                'category_id' => rand(1, 6),
                'customer_id' => rand(1, 10),
                'buy_date' => now()->subYears(1),
                'warranty_end' => now()->addMonths(rand(-6, 12)),
            ]);
        }

        // 8. Warranty Cards
        for ($i = 1; $i <= 5; $i++) {
            WarrantyCard::create([
                'card_code' => "WC-" . rand(100000, 999999),
                'customer_id' => rand(1, 10),
                'device_id' => $i,
                'received_by' => 4, // Reception Lan
                'technician_id' => 3, // Tech Nguyễn
                'warranty_start' => now()->subMonths(1),
                'warranty_end' => now()->addMonths(11),
                'status' => 'Mới tiếp nhận',
                'customer_complaint' => 'Thiết bị lỗi không rõ nguyên nhân.'
            ]);
        }

        // 9. Repair Tickets
        $statuses = ['Mới tiếp nhận', 'Đang kiểm tra', 'Chờ linh kiện', 'Đang sửa', 'Hoàn thành', 'Đã trả khách'];
        for ($i = 1; $i <= 8; $i++) {
            RepairTicket::create([
                'ticket_code' => "TKT-" . str_pad($i, 5, '0', STR_PAD_LEFT),
                'customer_id' => rand(1, 10),
                'device_id' => $i,
                'technician_id' => 3,
                'description' => "Máy không lên nguồn, màn hình bị sọc.",
                'status' => $i > 4 ? 'Hoàn thành' : 'Đang sửa',
                'total_price' => rand(5, 20) * 100000,
                'received_date' => now()->subDays(rand(1, 10)),
                'quote_price' => rand(5, 50) * 100000,
                'is_confirmed' => rand(0, 1),
                'is_manager_approved' => rand(0, 1),
                'manager_id' => 2,
                'sla_hours' => 48
            ]);
        }

        // 10. Special Case for Testing Client Approval
        RepairTicket::create([
            'ticket_code' => "TKT-99999",
            'customer_id' => 1, // Phone 0987654320
            'device_id' => 1,
            'technician_id' => 3,
            'description' => "Cần thay màn hình cho máy Dell",
            'status' => 'Đang kiểm tra',
            'quote_price' => 1500000,
            'is_confirmed' => false,
            'is_manager_approved' => true,
            'manager_id' => 2,
            'received_date' => now()->subHours(2),
            'customer_note' => 'Vui lòng thay loại màn hình chính hãng.',
        ]);

        // 11. Special Case for Testing Rating
        RepairTicket::create([
            'ticket_code' => 'TKT-88888',
            'customer_id' => 1,
            'device_id' => 1,
            'technician_id' => 3,
            'description' => 'Sửa loa rè',
            'status' => 'Hoàn thành',
            'quote_price' => 500000,
            'is_confirmed' => true,
            'is_manager_approved' => true,
            'manager_id' => 2,
            'received_date' => now()->subDays(10),
            'finish_date' => now()->subDays(9),
            'rating' => 5,
            'feedback_note' => 'Dịch vụ rất tốt, nhân viên nhiệt tình!'
        ]);

        RepairTicket::create([
            'ticket_code' => 'TKT-77777',
            'customer_id' => 1,
            'device_id' => 1, // Cùng thiết bị với TKT-99999 để test lịch sử
            'technician_id' => 3,
            'description' => 'Vệ sinh máy định kỳ',
            'status' => 'Đã trả khách',
            'quote_price' => 100000,
            'is_confirmed' => true,
            'is_manager_approved' => true,
            'manager_id' => 2,
            'received_date' => now()->subMonths(6),
            'finish_date' => now()->subMonths(6)->addDays(1),
        ]);
    }
}
