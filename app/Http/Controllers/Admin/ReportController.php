<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RepairTicket;
use App\Models\RepairDetail;
use App\Models\Part;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Báo cáo doanh thu tháng hiện tại
        $monthlyRevenue = RepairTicket::whereMonth('received_date', date('m'))
            ->whereYear('received_date', date('Y'))
            ->sum('total_price');

        // 2. Báo cáo linh kiện sử dụng nhiều nhất
        $topParts = RepairDetail::select('part_id', DB::raw('SUM(quantity) as total_used'))
            ->with('part')
            ->groupBy('part_id')
            ->orderBy('total_used', 'desc')
            ->limit(5)
            ->get();

        // 3. Hiệu suất kỹ thuật viên
        $techPerformance = RepairTicket::select('technician_id', DB::raw('COUNT(*) as total_completed'))
            ->where('status', 'Hoàn thành')
            ->with('technician')
            ->groupBy('technician_id')
            ->orderBy('total_completed', 'desc')
            ->get();

        return view('admin.reports.index', compact('monthlyRevenue', 'topParts', 'techPerformance'));
    }
}
