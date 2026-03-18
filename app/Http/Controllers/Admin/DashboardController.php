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

        return view('admin.dashboard', compact(
            'totalTickets',
            'pendingTickets',
            'totalUsers',
            'totalRevenue',
            'recentTickets',
            'lowStockParts',
            'revenueData',
            'statusData'
        ));
    }
}
