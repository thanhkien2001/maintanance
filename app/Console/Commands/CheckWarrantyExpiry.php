<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WarrantyCard;
use App\Models\Notification;
use App\Models\User;

class CheckWarrantyExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'warranty:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kiểm tra và thông báo các phiếu bảo hành sắp hết hạn (trong 30 ngày tới)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $upcomingExpiries = WarrantyCard::where('status', 'active')
            ->where('warranty_end', '<=', now()->addDays(30))
            ->where('warranty_end', '>', now())
            ->get();

        $admins = User::whereHas('role', function($q) {
            $q->whereIn('role_name', ['Admin', 'Quản lý']);
        })->get();

        foreach ($upcomingExpiries as $card) {
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'type' => 'warning',
                    'title' => 'Bảo hành sắp hết hạn',
                    'message' => "Thiết bị {$card->device->serial_number} của {$card->customer->name} sẽ hết hạn vào {$card->warranty_end->format('d/m/Y')}.",
                    'link' => route('tech.warranties.show', $card->id)
                ]);
            }
        }

        $this->info("Đã kiểm tra xong " . $upcomingExpiries->count() . " phiếu bảo hành sắp hết hạn.");
    }
}
