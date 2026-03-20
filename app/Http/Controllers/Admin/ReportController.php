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

    public function downloadCsv()
    {
        $tickets = RepairTicket::with(['customer', 'technician'])->get();
        $filename = "bao-cao-doanh-thu-" . date('Y-m-d') . ".csv";
        
        $headers = array(
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Mã phiếu', 'Khách hàng', 'Kỹ thuật viên', 'Trạng thái', 'Tổng tiền', 'Ngày nhận');

        $callback = function() use($tickets, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom =( chr(0xEF) . chr(0xBB) . chr(0xBF) )); // Add BOM for Excel UTF-8
            fputcsv($file, $columns);

            foreach ($tickets as $ticket) {
                fputcsv($file, array(
                    $ticket->ticket_code,
                    $ticket->customer->name,
                    $ticket->technician ? $ticket->technician->name : 'N/A',
                    $ticket->status,
                    $ticket->total_price,
                    $ticket->received_date->format('Y-m-d H:i')
                ));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function downloadInventoryCsv()
    {
        $parts = Part::with('supplier')->get();
        $filename = "bao-cao-kho-" . date('Y-m-d') . ".csv";
        
        $headers = array(
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = ['Mã linh kiện', 'Tên linh kiện', 'Nhà cung cấp', 'Đơn giá', 'Tồn kho', 'Đơn vị'];

        $callback = function() use($parts, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom =( chr(0xEF) . chr(0xBB) . chr(0xBF) )); 
            fputcsv($file, $columns);

            foreach ($parts as $part) {
                fputcsv($file, [
                    $part->part_code,
                    $part->part_name,
                    $part->supplier ? $part->supplier->name : 'N/A',
                    $part->price,
                    $part->stock,
                    $part->unit
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
