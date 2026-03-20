<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\RepairTicket;
use App\Models\Part;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTickets = RepairTicket::count();
        $pendingTickets = RepairTicket::whereNotIn('status', ['Hoàn thành', 'Đã trả khách'])->count();
        $totalUsers = User::count();
        $totalRevenue = RepairTicket::sum('total_price');

        $recentTickets = RepairTicket::with(['customer', 'device'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $lowStockParts = Part::where('stock', '<', 20)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        // Data for Charts
        $revenueData = RepairTicket::selectRaw('MONTH(received_date) as month, SUM(total_price) as total')
            ->whereYear('received_date', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->all();

        $statusData = RepairTicket::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->all();

        // New stats for Dashboard
        $topParts = \App\Models\RepairDetail::select('part_id', \Illuminate\Support\Facades\DB::raw('SUM(quantity) as total_used'))
            ->with('part')
            ->groupBy('part_id')
            ->orderBy('total_used', 'desc')
            ->limit(5)
            ->get();

        $techPerformance = RepairTicket::select('technician_id', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total_completed'))
            ->where('status', 'Hoàn thành')
            ->with('technician')
            ->groupBy('technician_id')
            ->orderBy('total_completed', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTickets',
            'pendingTickets',
            'totalUsers',
            'totalRevenue',
            'recentTickets',
            'lowStockParts',
            'revenueData',
            'statusData',
            'topParts',
            'techPerformance'
        ))->with([
            'unassignedTickets' => RepairTicket::whereNull('technician_id')->count(),
            'pendingManagerApproval' => RepairTicket::where('quote_price', '>', 0)->where('is_manager_approved', false)->count(),
            'pendingPartApproval' => \App\Models\RepairDetail::where('is_approved', false)->count(),
        ]);
    }
}
